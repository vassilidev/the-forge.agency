@extends('layouts.app')

@section('title', "L'IA chez TFA : projets, prestations et sensibilisation | TFA The Forge Agency")
@section('description', "Taxcut, CFDT, CDG66, Koesio, Regald, Déjà chez moi : ce que TFA The Forge Agency a construit avec l'IA, nos prestations, et une sensibilisation gratuite à l'IA pour les TPE et PME.")

@php
    $calendly = 'https://calendly.com/vassili-joffroy/30min';
    $calendlyFree = 'https://calendly.com/vassili-joffroy/entretien-ia-gratuit-30-min';
    $whatsapp = 'https://wa.me/33760487334';
    $github = 'https://github.com/vassilidev';

    $types = [
        'client'       => 'Client',
        'contribution' => 'Contribution',
        'produit'      => 'Produit TFA',
        'oss'          => 'Open source',
        'prototype'    => 'Prototype',
    ];

    // Ordered by each repository's latest commit, newest first, like `git log`.
    $commits = [
        [
            'hash' => '8f3ed2b', 'date' => '14 déc. 2026', 'type' => 'client',
            'name' => 'Taxcut', 'url' => 'https://www.taxcut.fr',
            'title' => 'La déclaration de revenus, préparée et déposée pour vous',
            'body' => "Application client, espace des conseillers, portail des cabinets comptables et API pour les plateformes partenaires. L'IA intervient de la réception des justificatifs jusqu'au dépôt auprès des impôts.",
            'with' => 'Mistral AI · OpenRouter',
            'lines' => [
                ['+', "Lecture automatique des justificatifs, qu'ils arrivent par le site, par e-mail ou depuis un assistant comme Claude ou ChatGPT."],
                ['+', 'Classement des documents et détection des pièces manquantes.'],
                ['+', "Audit de chaque déclaration par un agent IA avant l'envoi aux impôts, en tenant compte des refus précédents."],
                ['+', 'Synthèse de la déclaration remise au client.'],
                ['!', "Les données personnelles sont masquées avant tout envoi à un modèle d'IA, et l'envoi est bloqué au moindre doute."],
                ['!', "Le calcul de l'impôt ne repose pas sur l'IA. Les points signalés par l'audit reviennent à un conseiller."],
            ],
        ],
        [
            'hash' => '48469e1', 'date' => '14 déc. 2026', 'type' => 'client',
            'name' => 'CFDT',
            'title' => 'Des notes de frais remplies à partir des justificatifs',
            'body' => "Plateformes pour la fédération F3C de la CFDT et pour C³ (Connaître, Comprendre, Construire), organisme de formation syndicale : formations, espace stagiaire, notes de frais.",
            'with' => 'Mistral AI',
            'lines' => [
                ['+', "Un ticket, un billet de train ou une facture d'hôtel devient une ligne de frais : marchand, date, montants, TVA, nuitées, trajet."],
                ['!', "Chaque montant doit être retrouvé tel qu'il est imprimé, sinon la ligne est signalée comme douteuse."],
                ['!', "Un valideur approuve les montants. Ce que la personne a saisi à la main n'est jamais écrasé."],
            ],
        ],
        [
            'hash' => '512f217', 'date' => '14 déc. 2026', 'type' => 'oss',
            'name' => 'VisioEffect', 'url' => 'https://vassilidev.github.io/VisioEffect/',
            'title' => 'Des effets de webcam déclenchés par les gestes',
            'body' => 'Une app Mac qui reconnaît les gestes de la main et la silhouette dans la webcam, pour Meet, Zoom, Teams et les autres.',
            'with' => 'Vision par ordinateur · macOS',
            'lines' => [
                ['+', "L'app apprend la façon dont chacun fait ses gestes, puis déclenche l'effet choisi."],
            ],
        ],
        [
            'hash' => '5b1910d', 'date' => '9 déc. 2026', 'type' => 'produit',
            'name' => 'CS2Peek', 'url' => 'https://cs2peek.com',
            'title' => 'Analyser les joueurs d\'une partie de Counter-Strike 2',
            'body' => "On colle la liste des joueurs d'une partie, et le site donne pour chacun un score de confiance, ses rangs et un plan de jeu.",
            'with' => 'OpenRouter',
            'lines' => [
                ['+', "Un résumé de chaque profil et des conseils de jeu, plus un analyste qui répond aux questions sur un joueur ou sur la partie."],
                ['!', "Le score de confiance vient d'un calcul expliqué point par point. L'IA ne peut le modifier que de 15 points au maximum."],
            ],
        ],
        [
            'hash' => 'cbfc4f2', 'date' => '27 nov. 2026', 'type' => 'oss',
            'name' => 'TermF', 'url' => 'https://vassilidev.github.io/TermF/',
            'title' => "Une équipe d'agents IA qui développe à partir d'un ticket",
            'body' => "L'outil que nous utilisons pour développer plus vite : un agent planifie, d'autres codent et testent en parallèle, un dernier relit.",
            'with' => 'Claude Code',
            'lines' => [
                ['!', 'Un développeur approuve chaque changement avant qu\'il soit intégré.'],
            ],
        ],
        [
            'hash' => 'e6670f4', 'date' => '10 oct. 2026', 'type' => 'produit',
            'name' => 'Déjà chez moi',
            'title' => "Un plan d'appartement devient une visite 3D",
            'body' => "On dépose le plan d'un appartement et on obtient en quelques minutes le plan redessiné et coté, la maquette 3D, la visite virtuelle et des photos.",
            'with' => 'OpenRouter, traitement dans l\'Union européenne · hébergement en France',
            'lines' => [
                ['+', "Le plan est lu puis relu par un modèle d'IA, et les murs, portes et fenêtres sont reconstruits."],
                ['!', "Des dizaines de contrôles automatiques passent avant l'envoi de la visite."],
            ],
        ],
        [
            'hash' => '90ecefe', 'date' => '9 juil. 2026', 'type' => 'prototype',
            'name' => 'Casting IA', 'url' => 'https://github.com/vassilidev/Trombi',
            'title' => 'Trouver un profil en le décrivant avec ses mots',
            'body' => "Un moteur de recherche pour agence de casting : on décrit la personne recherchée en français, l'outil trouve les profils et explique pourquoi.",
            'with' => 'OpenRouter · 9 modèles comparés',
            'lines' => [
                ['!', "L'opérateur valide ou corrige ce que l'IA a détecté, et son choix l'emporte toujours."],
            ],
        ],
        [
            'hash' => '2a8d72d', 'date' => '7 juil. 2026', 'type' => 'contribution',
            'name' => 'Koesio', 'url' => 'https://koesio.com/produit/kiosk/',
            'title' => 'Kiosk : factures électroniques et contrats lus par l\'IA',
            'body' => "Nous avons contribué au développement de Kiosk, la plateforme de Koesio, aux côtés de son équipe technique.",
            'with' => 'Mistral AI',
            'lines' => [
                ['+', 'Une facture fournisseur en PDF devient une facture électronique au format Factur-X.'],
                ['+', 'Les contrats déposés sont lus : client, dates, montants, préavis.'],
                ['!', "Les totaux sont lus sur la facture, jamais recalculés. S'ils ne tombent pas juste, une seconde lecture est lancée."],
            ],
        ],
        [
            'hash' => '8656669', 'date' => '7 juil. 2026', 'type' => 'contribution',
            'name' => 'Aniticar',
            'title' => 'Des annonces de véhicules rédigées automatiquement',
            'body' => "Plateforme d'annonces de véhicules d'occasion. La description est rédigée à partir de la marque, du modèle, de l'année, du kilométrage et des options.",
            'with' => 'OpenAI',
            'lines' => [],
        ],
        [
            'hash' => '5fbcc30', 'date' => '3 juil. 2026', 'type' => 'oss',
            'name' => 'Mnemo', 'url' => 'https://github.com/The-Forge-Agency/Mnemo',
            'title' => 'Une mémoire pour les assistants IA',
            'body' => "L'assistant retient les décisions et les conventions de chaque projet, et les retrouve à la session suivante.",
            'with' => 'Claude Code · Cursor',
            'lines' => [
                ['!', "Un tableau de bord permet de lire, corriger ou supprimer tout ce que l'IA a retenu."],
            ],
        ],
        [
            'hash' => 'b0c4580', 'date' => '9 mars 2026', 'type' => 'client',
            'name' => 'CDG66', 'url' => 'https://cdg66.fr/',
            'title' => 'Des arrêtés signés, lus et contrôlés',
            'body' => "Plateforme du Centre de gestion de la fonction publique territoriale des Pyrénées-Orientales, où les collectivités déposent leurs arrêtés signés.",
            'with' => 'Mistral AI',
            'lines' => [
                ['+', 'Les PDF qui regroupent plusieurs arrêtés sont découpés, puis chaque scan est lu.'],
                ['+', "L'agent, la date, l'intitulé et la référence sont extraits, puis l'arrêté est comparé au bon modèle."],
                ['!', "Consigne de ne rien inventer : une information absente reste vide. Les documents non traités reviennent à l'équipe du centre de gestion."],
            ],
        ],
        [
            'hash' => '79585ae', 'date' => '16 janv. 2026', 'type' => 'produit',
            'name' => 'Regald',
            'title' => 'Les menus du jour près de chez vous',
            'body' => "Une application pour trouver les restaurants et leurs menus. Côté restaurateur, une photo de l'ardoise suffit.",
            'with' => 'Mistral AI · OpenRouter',
            'lines' => [
                ['+', 'La photo du menu devient une carte structurée : rubriques, plats et prix.'],
                ['+', "Recherche en langage courant, menus traduits en 10 langues, fiches restaurants rédigées."],
                ['!', "Un prix n'est jamais deviné : en cas de doute il reste vide. Le restaurateur vérifie chaque plat avant publication."],
            ],
        ],
        [
            'hash' => 'f906ca8', 'date' => '10 oct. 2025', 'type' => 'contribution',
            'name' => 'ClubFunding',
            'title' => 'Le suivi des projets résumé en six langues',
            'body' => "Plateforme de financement participatif, surtout immobilier. Nous avons contribué à son développement.",
            'with' => 'Mistral AI',
            'lines' => [
                ['+', "À chaque point d'étape, l'IA rédige un résumé factuel pour les investisseurs, en français, anglais, espagnol, néerlandais, italien et allemand."],
            ],
        ],
    ];

    $others = [
        ['hash' => '7c23880', 'name' => 'CraftSync', 'desc' => 'Les mondes Minecraft synchronisés sur tous vos ordinateurs.', 'url' => 'https://vassilidev.github.io/CraftSync/'],
        ['hash' => 'aade825', 'name' => 'evict', 'desc' => 'Analyseur d\'espace disque gratuit pour macOS, Windows et Linux.', 'url' => 'https://vassilidev.github.io/evict/'],
        ['hash' => '317eb83', 'name' => 'EvictLib', 'desc' => 'Libérer de la place dans les photos iCloud, sans abonnement.', 'url' => 'https://vassilidev.github.io/EvictLib/'],
        ['hash' => 'be89a82', 'name' => 'UnLink', 'desc' => 'Extension Chrome qui nettoie la messagerie LinkedIn des relances sans réponse.', 'url' => 'https://github.com/The-Forge-Agency/unlink'],
    ];

    $services = [
        ['title' => "Intégrer l'IA dans votre application", 'desc' => "Lecture de documents, tri, recherche, rédaction, assistants : on ajoute l'IA là où elle fait gagner du temps, avec des contrôles et une validation humaine."],
        ['title' => 'Construire une plateforme sur mesure', 'desc' => "De la conception à la mise en production, puis la maintenance. Comme pour Taxcut, le CDG66 ou la CFDT."],
        ['title' => 'Reprendre et faire évoluer un existant', 'desc' => "Maintenance, correction de bugs et évolutions, y compris sur des applications anciennes : l'IA nous aide à comprendre le code plus vite."],
        ['title' => 'Cadrer un projet IA', 'desc' => "Quel usage, quelles données, quels risques (RGPD, règlement européen sur l'IA), quel budget, quel modèle."],
        ['title' => 'Former vos équipes', 'desc' => "Des sessions à la demande pour vos équipes, sur vos propres outils et vos propres cas d'usage."],
    ];

    $formats = [
        ['title' => 'Des cours gratuits', 'desc' => "Des cours et des interventions sur l'IA à Station F, au Wagon et à l'Escalator, pour les startups et les personnes en formation."],
        ['title' => 'Un entretien individuel', 'desc' => "30 minutes avec un dirigeant, une association ou une startup pour faire le point sur l'IA et l'orienter vers les bons interlocuteurs."],
        ['title' => 'Des ateliers et interventions', 'desc' => "Pour les incubateurs, associations, clubs d'entreprises, réseaux, fédérations et collectivités, en présentiel ou en ligne."],
        ['title' => "Des retours d'expérience", 'desc' => 'Des contenus publiés en ligne à partir de projets réels : ce qui marche, ce qui coince, ce que ça coûte.'],
    ];

    $resources = [
        ['name' => "Osez l'IA", 'desc' => "Le plan national pour l'adoption de l'IA", 'url' => 'https://www.entreprises.gouv.fr/osez-lia'],
        ['name' => 'France Num', 'desc' => 'Guides et experts du numérique', 'url' => 'https://www.francenum.gouv.fr/'],
        ['name' => "Accélérez avec l'IA", 'desc' => "Cas d'usage par secteur (Bpifrance)", 'url' => 'https://conseil.bpifrance.fr/accelerez-ia'],
        ['name' => 'Diag Data IA', 'desc' => 'Un diagnostic accompagné (Bpifrance)', 'url' => 'https://www.bpifrance.fr/catalogue-offres/diag-data-ia'],
        ['name' => "Offreurs de solutions d'IA", 'desc' => 'Le catalogue pour les PME et ETI', 'url' => 'https://cartographie.hub-franceia.fr/OsezIA'],
    ];
@endphp

@push('styles')
    <style>
        .commit-node { background: #ff79c6; border: 2px solid #ff79c6; }
        @supports (animation-timeline: view()) {
            @media (prefers-reduced-motion: no-preference) {
                .commit-rail-fill {
                    transform-origin: top;
                    animation: commit-rail-fill linear both;
                    animation-timeline: view();
                    animation-range: cover 0% cover 100%;
                }
                @keyframes commit-rail-fill {
                    from { transform: scaleY(0); }
                    to { transform: scaleY(1); }
                }
                .commit-node {
                    animation: commit-node-on linear both;
                    animation-timeline: view();
                    animation-range: entry 0% entry 80%;
                }
                @keyframes commit-node-on {
                    from { background: #111827; transform: scale(.6); }
                    to { background: #ff79c6; transform: scale(1); }
                }
            }
        }
    </style>
@endpush

@section('content')
    <main class="bg-gray-900 text-[#f8f8f2]">
        <section class="container mx-auto max-w-7xl px-4 pt-12 pb-20 lg:pt-20 lg:grid lg:grid-cols-[23rem_minmax(0,1fr)] xl:grid-cols-[27rem_minmax(0,1fr)] lg:gap-16 xl:gap-24">
            <div class="lg:sticky lg:top-28 lg:self-start">
                <h1 class="text-4xl sm:text-5xl xl:text-[3.5rem] font-extrabold leading-[1.05] tracking-tight text-balance">
                    Ce que nous avons <span class="text-[#ff79c6]">construit avec l'IA</span>, projet par projet.
                </h1>
                <p class="mt-6 text-lg leading-relaxed text-gray-300">
                    Je suis Vassili Joffroy, fondateur de TFA The Forge Agency. Pour chaque projet, voici ce que fait l'IA et où un humain garde la main.
                </p>
                <div class="mt-8 flex flex-col sm:flex-row lg:flex-col gap-3">
                    <a id="cta-rdv" href="{{ $calendly }}" target="_blank" rel="noopener noreferrer"
                       class="inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-lg bg-[#ff79c6] px-6 py-3 font-bold text-[#1e1f29] transition hover:bg-[#ff92d0]">
                        <x-far-calendar class="h-4 w-4" aria-hidden="true"/>
                        Réserver 30 minutes
                    </a>
                    <a href="#sensibilisation"
                       class="inline-flex items-center justify-center whitespace-nowrap rounded-lg border-2 border-[#50fa7b] px-6 py-3 font-bold text-[#50fa7b] transition hover:bg-[#50fa7b] hover:text-[#1e1f29]">
                        Sensibilisation gratuite
                    </a>
                </div>
                <p class="mt-6 flex flex-wrap gap-x-5 gap-y-2 text-sm text-gray-400">
                    <a href="{{ $github }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 hover:text-[#f8f8f2]">
                        <x-fab-github class="h-4 w-4" aria-hidden="true"/> Mon GitHub
                    </a>
                    <a href="{{ $whatsapp }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 hover:text-[#f8f8f2]">
                        <x-fab-whatsapp class="h-4 w-4" aria-hidden="true"/> WhatsApp
                    </a>
                    <a href="#prestations" class="hover:text-[#f8f8f2]">Nos prestations</a>
                </p>
            </div>

            <div class="mt-14 lg:mt-0">
                <div class="border-b border-[#44475a] pb-4">
                    <h2 class="text-2xl font-bold">Nos projets IA, du plus récent au plus ancien</h2>
                    <p class="mt-2 text-sm text-gray-400">
                        Date de la dernière mise à jour du code
                        <span class="mx-2 text-[#44475a]">|</span>
                        <span class="font-fira font-bold text-[#50fa7b]">+</span> ce que fait l'IA
                        <span class="mx-2 text-[#44475a]">|</span>
                        <span class="font-fira font-bold text-[#ffb86c]">!</span> où un humain garde la main
                    </p>
                </div>

                <ol class="relative mt-8">
                    <span class="absolute left-[7px] top-2 bottom-2 w-0.5 bg-[#44475a]" aria-hidden="true"></span>
                    <span class="commit-rail-fill absolute left-[7px] top-2 bottom-2 w-0.5 bg-[#ff79c6]" aria-hidden="true"></span>
                    @foreach($commits as $c)
                        <li class="relative pl-10 pb-12 last:pb-0">
                            <span class="commit-node absolute left-0 top-1.5 h-4 w-4 rounded-full ring-4 ring-gray-900" aria-hidden="true"></span>
                            <div class="flex flex-wrap items-baseline gap-x-3 gap-y-1">
                                <span class="font-fira text-sm text-[#f1fa8c]">{{ $c['hash'] }}</span>
                                <h3 class="text-2xl font-bold leading-snug">
                                    @isset($c['url'])
                                        <a href="{{ $c['url'] }}" target="_blank" rel="noopener noreferrer" class="group inline-flex items-baseline gap-2 hover:text-[#ff79c6]">
                                            {{ $c['name'] }}
                                            <x-fas-arrow-up-right-from-square class="h-3.5 w-3.5 self-center text-gray-500 group-hover:text-[#ff79c6]" aria-hidden="true"/>
                                        </a>
                                    @else
                                        {{ $c['name'] }}
                                    @endisset
                                </h3>
                                <span class="rounded border border-[#6272a4] px-1.5 py-0.5 text-xs font-semibold text-gray-200">{{ $types[$c['type']] }}</span>
                                <span class="font-fira text-sm text-[#8be9fd] sm:ml-auto"><span class="sr-only">Mis à jour le </span>{{ $c['date'] }}</span>
                            </div>
                            <p class="mt-1 text-lg font-semibold text-gray-200 text-balance">{{ $c['title'] }}</p>
                            <p class="mt-3 max-w-[65ch] leading-relaxed text-gray-300">{{ $c['body'] }}</p>

                            @if($c['lines'])
                                <details class="group/d mt-4 max-w-[72ch] overflow-hidden rounded-lg bg-[#282a36]" @if($c['type'] === 'client') open @endif>
                                    <summary class="flex cursor-pointer list-none items-center justify-between gap-4 px-4 py-2.5 text-sm [&::-webkit-details-marker]:hidden">
                                        <span><span class="font-semibold text-gray-100">{{ collect($c['lines'])->contains(fn ($l) => $l[0] === '!') ? "Ce que fait l'IA, où un humain garde la main" : "Ce que fait l'IA" }}</span> <span class="text-gray-400">· {{ $c['with'] }}</span></span>
                                        <x-fas-chevron-down class="h-3 w-3 shrink-0 text-gray-400 transition-transform group-open/d:rotate-180" aria-hidden="true"/>
                                    </summary>
                                    <ul class="space-y-2 border-t border-[#343746] px-4 py-3 text-[0.95rem] leading-relaxed">
                                        @foreach($c['lines'] as [$mark, $text])
                                            <li class="grid grid-cols-[1.25rem_1fr]">
                                                <span class="font-fira font-bold {{ $mark === '+' ? 'text-[#50fa7b]' : 'text-[#ffb86c]' }}" aria-hidden="true">{{ $mark }}</span>
                                                <span class="text-gray-200"><span class="sr-only">{{ $mark === '+' ? "Ce que fait l'IA : " : 'Contrôle humain : ' }}</span>{{ $text }}</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                </details>
                            @else
                                <p class="mt-3 text-sm text-gray-400">Outils d'IA : {{ $c['with'] }}</p>
                            @endif
                        </li>
                    @endforeach
                </ol>

                <div class="mt-16 border-t border-[#44475a] pt-8">
                    <h2 class="text-2xl font-bold">Et nos autres outils, sans IA</h2>
                    <ul class="mt-6 divide-y divide-[#343746]">
                        @foreach($others as $o)
                            <li>
                                <a href="{{ $o['url'] }}" target="_blank" rel="noopener noreferrer" class="group grid grid-cols-[4.5rem_1fr] sm:grid-cols-[4.5rem_8rem_1fr] gap-x-4 gap-y-1 py-3">
                                    <span class="font-fira text-sm text-[#f1fa8c]">{{ $o['hash'] }}</span>
                                    <span class="font-semibold group-hover:text-[#ff79c6]">{{ $o['name'] }}</span>
                                    <span class="col-start-2 sm:col-start-auto text-sm text-gray-400">{{ $o['desc'] }}</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                    <a href="{{ $github }}" target="_blank" rel="noopener noreferrer" class="mt-6 inline-flex items-center gap-2 font-semibold text-[#8be9fd] hover:underline">
                        <x-fab-github class="h-4 w-4" aria-hidden="true"/> Tous nos dépôts sur GitHub
                    </a>
                </div>
            </div>
        </section>

        <section id="prestations" class="scroll-mt-24 border-t border-[#343746] bg-[#282a36] px-4 py-20">
            <div class="container mx-auto max-w-6xl">
                <div class="grid gap-12 lg:grid-cols-[minmax(0,5fr)_minmax(0,7fr)]">
                    <div>
                        <h2 class="text-3xl sm:text-4xl font-extrabold leading-tight text-balance">Nos prestations</h2>
                        <p class="mt-5 text-lg leading-relaxed text-gray-300">
                            Nous développons nous-mêmes avec l'IA. Des agents de code préparent, testent et relisent le travail, et un développeur valide chaque changement. Les délais sont plus courts, les coûts de développement baissent et un prototype se monte vite, pour tester une idée avant d'investir.
                        </p>
                        <a href="{{ $calendly }}" target="_blank" rel="noopener noreferrer"
                           class="mt-8 inline-flex items-center gap-2 rounded-lg bg-[#ff79c6] px-6 py-3 font-bold text-[#1e1f29] transition hover:bg-[#ff92d0]">
                            <x-far-calendar class="h-4 w-4" aria-hidden="true"/>
                            Parler de votre projet
                        </a>
                    </div>
                    <dl class="divide-y divide-[#44475a] border-y border-[#44475a]">
                        @foreach($services as $s)
                            <div class="py-5 sm:grid sm:grid-cols-[14rem_1fr] sm:gap-6">
                                <dt class="font-semibold">{{ $s['title'] }}</dt>
                                <dd class="mt-1 sm:mt-0 leading-relaxed text-gray-300">{{ $s['desc'] }}</dd>
                            </div>
                        @endforeach
                    </dl>
                </div>
            </div>
        </section>

        <section id="sensibilisation" class="scroll-mt-24 px-4 py-20">
            <div class="container mx-auto max-w-6xl rounded-3xl border-2 border-[#50fa7b]/50 p-6 sm:p-12">
                <div class="grid gap-10 lg:grid-cols-2">
                    <div>
                        <h2 class="text-3xl sm:text-4xl font-extrabold leading-tight text-balance">
                            Sensibiliser les TPE et PME à l'IA, <span class="text-[#50fa7b]">gratuitement</span>
                        </h2>
                        <p class="mt-5 leading-relaxed text-gray-300">
                            En dehors des prestations de TFA, je donne de mon temps aux dirigeants de TPE et de PME, aux associations et aux incubateurs qui veulent y voir clair : par où commencer, quels risques anticiper (données, RGPD, règlement européen sur l'IA, dépendance à un fournisseur) et quels coûts prévoir.
                        </p>
                        <p class="mt-4 leading-relaxed text-gray-300">
                            Ces échanges sont gratuits et sans contenu commercial. Les demandes reçues dans ce cadre ne sont jamais traitées comme des prospects, et je présente plusieurs solutions plutôt que les nôtres.
                        </p>
                    </div>
                    <ul class="space-y-6">
                        @foreach($formats as $f)
                            <li>
                                <h3 class="font-semibold text-lg">{{ $f['title'] }}</h3>
                                <p class="mt-1 leading-relaxed text-gray-300">{{ $f['desc'] }}</p>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <h3 class="mt-14 text-xl font-semibold">Les dispositifs publics vers lesquels j'oriente</h3>
                <ul class="mt-5 grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach($resources as $r)
                        <li>
                            <a href="{{ $r['url'] }}" target="_blank" rel="noopener noreferrer"
                               class="group flex h-full items-start justify-between gap-3 rounded-xl border border-[#44475a] p-4 transition-colors hover:border-[#50fa7b]">
                                <span>
                                    <span class="font-semibold text-[#50fa7b]">{{ $r['name'] }}</span>
                                    <span class="mt-1 block text-sm text-gray-400">{{ $r['desc'] }}</span>
                                </span>
                                <x-fas-arrow-up-right-from-square class="mt-1 h-3.5 w-3.5 shrink-0 text-gray-500 group-hover:text-[#50fa7b]" aria-hidden="true"/>
                            </a>
                        </li>
                    @endforeach
                </ul>

                <div class="mt-12 flex flex-col gap-6 border-t border-[#44475a] pt-8 md:flex-row md:items-center md:justify-between">
                    <p class="max-w-2xl leading-relaxed text-gray-300">
                        Objectif : au moins une action de sensibilisation par mois. Cette démarche s'inscrit dans ma candidature au réseau des Ambassadeurs IA du plan national Osez l'IA.
                    </p>
                    <a href="{{ $calendlyFree }}" target="_blank" rel="noopener noreferrer"
                       class="inline-flex shrink-0 items-center justify-center gap-2 rounded-lg bg-[#50fa7b] px-6 py-3 font-bold text-[#1e1f29] transition hover:bg-[#7bfb9a]">
                        <x-far-calendar class="h-4 w-4" aria-hidden="true"/>
                        Demander un entretien gratuit
                    </a>
                </div>
            </div>
        </section>

        @include('partials.contact')
    </main>
@endsection
