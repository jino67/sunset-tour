<?php

namespace App\Console\Commands;

use App\Models\CodePromo;
use App\Models\CodePromoJournal;
use App\Models\Commercial;
use App\Models\Conversation;
use App\Models\DemandePrivatisation;
use App\Models\MessageContact;
use App\Models\Prospect;
use App\Models\Reservation;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Console\Command;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * Retire du site en ligne les données créées pendant une séance d'essais.
 *
 * Sans --confirmer, la commande ne fait que lister ce qu'elle supprimerait :
 * on relit, puis on relance avec --confirmer.
 *
 * Le téléphone est reconnu quel que soit son format (« +226 67 47 75 35 »,
 * « 67477535 », « 0022667477535 ») : on compare les 8 derniers chiffres.
 * Pour ne jamais toucher un vrai client dont le numéro finirait pareil, seules
 * les données créées depuis --depuis (aujourd'hui par défaut) sont visées.
 *
 * Une réservation confirmée rend ses places à la croisière avant d'être
 * supprimée, avec ses versements.
 */
class NettoyerEssais extends Command
{
    protected $signature = 'essais:nettoyer
        {--telephone=* : numéro utilisé pendant les essais, tout format}
        {--email=* : adresse e-mail utilisée pendant les essais}
        {--code=* : code promo créé pour les essais}
        {--commercial=* : identifiant d\'un compte commercial d\'essai}
        {--admin=* : adresse d\'un accès admin temporaire à retirer}
        {--depuis= : date de début des essais, AAAA-MM-JJ (aujourd\'hui par défaut)}
        {--confirmer : supprime réellement ; sans elle, la commande ne fait que lister}';

    protected $description = 'Liste puis supprime les données créées pendant des essais sur le site en ligne';

    private const CHIFFRES_COMPARES = 8;

    public function handle(): int
    {
        $telephones = collect($this->option('telephone'))
            ->map(fn ($t) => substr(preg_replace('/\D/', '', (string) $t), -self::CHIFFRES_COMPARES))
            ->filter(fn ($t) => strlen($t) === self::CHIFFRES_COMPARES)
            ->values();
        $emails = collect($this->option('email'))->map(fn ($e) => mb_strtolower(trim((string) $e)))->filter()->values();
        $codes = collect($this->option('code'))->map(fn ($c) => CodePromo::normaliser((string) $c))->filter()->values();
        $commerciaux = collect($this->option('commercial'))->map(fn ($c) => Commercial::normaliserIdentifiant((string) $c))->filter()->values();
        $admins = collect($this->option('admin'))->map(fn ($e) => mb_strtolower(trim((string) $e)))->filter()->values();

        if ($telephones->isEmpty() && $emails->isEmpty() && $codes->isEmpty() && $commerciaux->isEmpty() && $admins->isEmpty()) {
            $this->error('Indiquez au moins --telephone, --email, --code, --commercial ou --admin.');

            return self::INVALID;
        }

        try {
            $depuis = CarbonImmutable::parse($this->option('depuis') ?: 'today')->startOfDay();
        } catch (\Throwable) {
            $this->error('Date --depuis illisible. Format attendu : AAAA-MM-JJ.');

            return self::INVALID;
        }

        $correspond = function (?string $telephone, ?string $email) use ($telephones, $emails): bool {
            $chiffres = preg_replace('/\D/', '', (string) $telephone);
            if ($chiffres !== '' && $telephones->contains(fn ($t) => str_ends_with($chiffres, $t))) {
                return true;
            }

            return $email !== null && $emails->contains(mb_strtolower(trim($email)));
        };

        $codesIds = $codes->isEmpty() ? collect() : CodePromo::whereIn('code', $codes)->pluck('id');

        $reservations = Reservation::where('created_at', '>=', $depuis)->get()
            ->filter(fn (Reservation $r) => $correspond($r->telephone, $r->email)
                || $correspond($r->paiement_telephone, null)
                || ($r->code_promo_id && $codesIds->contains($r->code_promo_id)))
            ->values();
        $prospects = Prospect::where('created_at', '>=', $depuis)->get()
            ->filter(fn (Prospect $p) => $correspond($p->telephone, $p->email))->values();
        $privatisations = DemandePrivatisation::where('created_at', '>=', $depuis)->get()
            ->filter(fn (DemandePrivatisation $d) => $correspond($d->telephone, $d->email))->values();
        $messages = MessageContact::where('created_at', '>=', $depuis)->get()
            ->filter(fn (MessageContact $m) => $correspond(null, $m->email))->values();
        $conversations = Conversation::where('created_at', '>=', $depuis)->where('canal', 'whatsapp')->get()
            ->filter(fn (Conversation $c) => $correspond($c->identifiant, null))->values();
        $codesPromo = $codes->isEmpty() ? collect() : CodePromo::whereIn('code', $codes)->get();
        $comptes = $commerciaux->isEmpty() ? collect() : Commercial::whereIn('identifiant', $commerciaux)->withCount('saisies')->get();
        $acces = $admins->isEmpty() ? collect() : User::whereIn(DB::raw('lower(email)'), $admins)->get();

        $this->line('Données créées depuis le '.$depuis->format('d/m/Y').' :');
        $this->newLine();
        $this->lister('Réservations', $reservations, fn (Reservation $r) => sprintf(
            '%s  %s %s  %s  %s F  %s%s',
            $r->reference, $r->prenom, $r->nom, $r->telephone, number_format((int) $r->montant, 0, ',', ' '),
            $r->statut, $r->places_decomptees ? ' (rend '.$r->nombre_personnes.' place(s))' : ''
        ));
        $this->lister('Inscriptions Découvrir / participants', $prospects, fn (Prospect $p) => "{$p->prenom} {$p->nom}  {$p->telephone}  {$p->email}");
        $this->lister('Demandes de privatisation', $privatisations, fn (DemandePrivatisation $d) => "{$d->nom}  {$d->telephone}");
        $this->lister('Messages de contact', $messages, fn (MessageContact $m) => "{$m->nom}  {$m->sujet}");
        $this->lister('Conversations WhatsApp', $conversations, fn (Conversation $c) => "{$c->identifiant}  {$c->nombre_messages} message(s)");
        $this->lister('Codes promo', $codesPromo, fn (CodePromo $c) => "{$c->code}  {$c->beneficiaire}");
        $this->lister('Comptes commerciaux', $comptes, fn (Commercial $c) => "{$c->identifiant}  {$c->nom}  {$c->saisies_count} saisie(s)");
        $this->lister('Accès admin', $acces, fn (User $u) => "{$u->email}  {$u->name}");

        $total = $reservations->count() + $prospects->count() + $privatisations->count() + $messages->count()
            + $conversations->count() + $codesPromo->count() + $comptes->count() + $acces->count();

        if ($total === 0) {
            $this->info('Rien à supprimer.');

            return self::SUCCESS;
        }

        if (! $this->option('confirmer')) {
            $this->newLine();
            $this->warn('Rien n\'a été supprimé. Relisez la liste, puis relancez la même commande avec --confirmer.');

            return self::SUCCESS;
        }

        if ($acces->isNotEmpty() && User::count() - $acces->count() < 1) {
            $this->error('Ce serait supprimer le dernier accès admin : opération refusée.');

            return self::FAILURE;
        }

        DB::transaction(function () use ($reservations, $prospects, $privatisations, $messages, $conversations, $codesPromo, $comptes, $acces, $codes) {
            foreach ($reservations as $reservation) {
                $verrouillee = Reservation::whereKey($reservation->id)->lockForUpdate()->first();
                $verrouillee->libererPlaces();
                $verrouillee->paiements()->delete();
                $verrouillee->delete();
            }

            Prospect::whereIn('id', $prospects->pluck('id'))->delete();
            DemandePrivatisation::whereIn('id', $privatisations->pluck('id'))->delete();
            MessageContact::whereIn('id', $messages->pluck('id'))->delete();
            Conversation::whereIn('id', $conversations->pluck('id'))->get()->each->delete();

            foreach ($comptes as $compte) {
                $compte->saisies()->delete();
                $compte->delete();
            }

            foreach ($codesPromo as $code) {
                if (Reservation::where('code_promo_id', $code->id)->exists()) {
                    $this->warn("Code {$code->code} gardé : une vraie réservation l'utilise.");

                    continue;
                }
                $code->delete();
            }
            if ($codes->isNotEmpty()) {
                CodePromoJournal::whereIn('code', $codes)->delete();
            }

            User::whereIn('id', $acces->pluck('id'))->delete();
        });

        Log::info('Données d\'essai supprimées', [
            'reservations' => $reservations->pluck('reference')->all(),
            'prospects' => $prospects->count(),
            'privatisations' => $privatisations->count(),
            'messages' => $messages->count(),
            'conversations' => $conversations->count(),
            'codes' => $codesPromo->pluck('code')->all(),
            'commerciaux' => $comptes->pluck('identifiant')->all(),
            'admins' => $acces->count(),
        ]);

        $this->newLine();
        $this->info("Supprimé : {$total} élément(s).");

        return self::SUCCESS;
    }

    private function lister(string $titre, Collection $elements, callable $ligne): void
    {
        if ($elements->isEmpty()) {
            return;
        }

        $this->line("<comment>{$titre}</comment> ({$elements->count()})");
        foreach ($elements as $element) {
            $this->line('  '.$ligne($element));
        }
        $this->newLine();
    }
}
