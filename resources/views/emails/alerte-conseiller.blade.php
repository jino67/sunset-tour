@php
    $nouveau = $motif === 'nouveau';
    $whatsapp = $conversation->canal === 'whatsapp';
@endphp
<x-mail-shell
    :titre="$nouveau ? 'Nouvelle conversation' : 'Un client attend un conseiller'"
    :surtitre="$conversation->canalLibelle()"
>

    <p style="margin:0 0 22px; font-family:Helvetica,Arial,sans-serif; font-size:15px; line-height:24px; color:#1c1c1c;">
        @if ($nouveau)
            {{ $raison }} Ouvrez la conversation et cliquez sur « Prendre la main » : l'assistant se tait
            aussitôt et vous lui écrivez vous-même.
        @else
            {{ $raison }} L'assistant ne lui répond plus tant qu'un conseiller n'a pas pris le relais
            ou ne lui a pas rendu la main.
        @endif
    </p>

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color:#ffffff; border:1px solid #f0f0f0; border-radius:12px;">
        <tr>
            <td style="padding:18px 20px;">
                <p style="margin:0 0 4px; font-family:Helvetica,Arial,sans-serif; font-size:11px; letter-spacing:1.5px; text-transform:uppercase; color:#8a8a8a;">Client</p>
                <p style="margin:0 0 6px; font-family:Helvetica,Arial,sans-serif; font-size:17px; font-weight:bold; color:#121212;">{{ $conversation->titre() }}</p>
                <p style="margin:0; font-family:Helvetica,Arial,sans-serif; font-size:14px; line-height:22px; color:#4d4d4d;">
                    @if ($whatsapp)
                        <a href="tel:{{ $conversation->telephoneLisible() }}" style="color:#2b2b2b; text-decoration:none;">{{ $conversation->telephoneLisible() }}</a>
                    @else
                        Visiteur du site, sur le webchat
                    @endif
                </p>
            </td>
        </tr>
    </table>

    @if ($derniers->isNotEmpty())
        <p style="margin:24px 0 10px; font-family:Helvetica,Arial,sans-serif; font-size:11px; letter-spacing:1.5px; text-transform:uppercase; color:#8a8a8a;">Derniers messages</p>
        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
            @foreach ($derniers as $m)
                <tr>
                    <td style="padding:9px 12px; border-left:3px solid {{ $m->estVisiteur() ? '#ffc300' : '#d9d9d9' }}; background-color:#fafafa;">
                        <p style="margin:0 0 3px; font-family:Helvetica,Arial,sans-serif; font-size:11px; color:#8a8a8a;">
                            {{ $m->estVisiteur() ? 'Client' : ($m->estConseiller() ? 'Conseiller'.($m->auteur ? ' · '.$m->auteur : '') : 'Assistant') }}
                            · {{ $m->created_at?->format('d/m H\hi') }}
                        </p>
                        <p style="margin:0; font-family:Helvetica,Arial,sans-serif; font-size:14px; line-height:21px; color:#1c1c1c;">{{ \Illuminate\Support\Str::limit($m->contenu, 400) }}</p>
                    </td>
                </tr>
                <tr><td style="height:6px; line-height:6px; font-size:6px;">&nbsp;</td></tr>
            @endforeach
        </table>
    @endif

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin-top:22px;">
        <tr>
            <td align="center" style="background-color:#121212; border-radius:8px;">
                <a
                    href="{{ route('admin.conversations.show', $conversation) }}"
                    style="display:inline-block; padding:13px 28px; font-family:Helvetica,Arial,sans-serif; font-size:14px; font-weight:bold; color:#ffffff; text-decoration:none;"
                >{{ $nouveau ? 'Ouvrir la conversation' : 'Répondre depuis le back-office' }}</a>
            </td>
        </tr>
    </table>

    <p style="margin:12px 0 0; text-align:center; font-family:Helvetica,Arial,sans-serif; font-size:13px; line-height:20px; color:#4d4d4d;">
        Commercial ? <a href="{{ route('espace.conversations.show', $conversation) }}" style="color:#2b2b2b; font-weight:bold;">Ouvrez-la dans votre espace commercial</a>
    </p>

    <p style="margin:18px 0 0; font-family:Helvetica,Arial,sans-serif; font-size:12px; line-height:19px; color:#8a8a8a;">
        @if ($whatsapp)
            La réponse part du numéro WhatsApp officiel de Sunset Tour. WhatsApp n'autorise une réponse libre
            que dans les 24 heures qui suivent le dernier message du client : au-delà, appelez-le.
        @else
            La réponse s'affiche dans la fenêtre de discussion du visiteur s'il est encore sur le site,
            sinon à son prochain passage avec le même navigateur.
        @endif
    </p>

</x-mail-shell>
