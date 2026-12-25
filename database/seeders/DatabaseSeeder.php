<?php

namespace Database\Seeders;

use App\Models\BaseDeConnaissance;
use App\Models\Equipement;
use App\Models\Intervention;
use App\Models\InterventionAction;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Remplit la base de données avec des données de démonstration fictives.
     * Comptes de démo : admin@demo.local / tech@demo.local / tech2@demo.local / employe@demo.local.
     * Le mot de passe est fourni par DEMO_PASSWORD (voir .env.example).
     */
    public function run(): void
    {
        $demoPassword = $this->demoPassword();
        $passwordHash = Hash::make($demoPassword);

        InterventionAction::query()->delete();
        Intervention::query()->delete();
        BaseDeConnaissance::query()->delete();
        Equipement::query()->delete();
        User::query()->delete();

        // ----------------------------------------------------------------
        // 1. Utilisateurs (1 Admin + 2 Techniciens + 5 Employés)
        // ----------------------------------------------------------------

        $admin = User::create([
            'nom'         => 'Demo',
            'prenom'      => 'Admin',
            'email'       => 'admin@demo.local',
            'password'    => $passwordHash,
            'role'        => 'Administrateur',
            'departement' => 'Informatique',
        ]);
        $admin->markEmailAsVerified();

        $tech1 = User::create([
            'nom'         => 'Demo',
            'prenom'      => 'Lucas',
            'email'       => 'tech@demo.local',
            'password'    => $passwordHash,
            'role'        => 'Technicien',
            'departement' => 'Informatique',
        ]);
        $tech1->markEmailAsVerified();

        $tech2 = User::create([
            'nom'         => 'Demo',
            'prenom'      => 'Ines',
            'email'       => 'tech2@demo.local',
            'password'    => $passwordHash,
            'role'        => 'Technicien',
            'departement' => 'Informatique',
        ]);
        $tech2->markEmailAsVerified();

        $employes = [
            User::create([
                'nom'         => 'Demo',
                'prenom'      => 'Emma',
                'email'       => 'employe@demo.local',
                'password'    => $passwordHash,
                'role'        => 'Employé',
                'departement' => 'RH',
            ]),
            User::create([
                'nom'         => 'Demo',
                'prenom'      => 'Hugo',
                'email'       => 'employe2@demo.local',
                'password'    => $passwordHash,
                'role'        => 'Employé',
                'departement' => 'Comptabilité',
            ]),
            User::create([
                'nom'         => 'Demo',
                'prenom'      => 'Lina',
                'email'       => 'employe3@demo.local',
                'password'    => $passwordHash,
                'role'        => 'Employé',
                'departement' => 'Production',
            ]),
            User::create([
                'nom'         => 'Demo',
                'prenom'      => 'Omar',
                'email'       => 'employe4@demo.local',
                'password'    => $passwordHash,
                'role'        => 'Employé',
                'departement' => 'Logistique',
            ]),
            User::create([
                'nom'         => 'Demo',
                'prenom'      => 'Sofia',
                'email'       => 'employe5@demo.local',
                'password'    => $passwordHash,
                'role'        => 'Employé',
                'departement' => 'Informatique',
            ]),
        ];

        foreach ($employes as $employe) {
            $employe->markEmailAsVerified();
        }

        // ----------------------------------------------------------------
        // 2. Équipements (12 au total — statuts mixtes)
        // ----------------------------------------------------------------

        $equipements = [
            Equipement::create([
                'nom'              => 'Portable Dell — Emma Demo',
                'categorie'        => 'Ordinateur portable',
                'description'      => 'Poste de travail nomade affecté au service RH.',
                'code_inventaire'  => 'PC-PORT-001',
                'marque'           => 'Dell',
                'modele'           => 'Latitude 5520',
                'numero_serie'     => 'DL5520-TN-001',
                'date_acquisition' => '2023-01-15',
                'statut'           => 'En service',
                'id_utilisateur'   => $employes[0]->id,
            ]),
            Equipement::create([
                'nom'              => 'Portable HP — Hugo Demo',
                'categorie'        => 'Ordinateur portable',
                'description'      => 'Poste de travail nomade affecté à la Comptabilité.',
                'code_inventaire'  => 'PC-PORT-002',
                'marque'           => 'HP',
                'modele'           => 'EliteBook 840',
                'numero_serie'     => 'HP840-TN-002',
                'date_acquisition' => '2023-03-10',
                'statut'           => 'En service',
                'id_utilisateur'   => $employes[1]->id,
            ]),
            Equipement::create([
                'nom'              => 'Portable Lenovo — Lina Demo',
                'categorie'        => 'Ordinateur portable',
                'description'      => 'Poste de travail nomade affecté à la Production.',
                'code_inventaire'  => 'PC-PORT-003',
                'marque'           => 'Lenovo',
                'modele'           => 'ThinkPad E15',
                'numero_serie'     => 'LN-E15-TN-003',
                'date_acquisition' => '2022-11-20',
                'statut'           => 'En panne',
                'id_utilisateur'   => $employes[2]->id,
            ]),
            Equipement::create([
                'nom'              => 'Portable Asus — Omar Demo',
                'categorie'        => 'Ordinateur portable',
                'description'      => 'Poste de travail nomade affecté à la Logistique.',
                'code_inventaire'  => 'PC-PORT-004',
                'marque'           => 'Asus',
                'modele'           => 'ExpertBook B1',
                'numero_serie'     => 'AS-B1-TN-004',
                'date_acquisition' => '2023-06-05',
                'statut'           => 'En service',
                'id_utilisateur'   => $employes[3]->id,
            ]),
            Equipement::create([
                'nom'              => 'Portable Dell — Sofia Demo',
                'categorie'        => 'Ordinateur portable',
                'description'      => 'Poste de travail nomade affecté au service Informatique.',
                'code_inventaire'  => 'PC-PORT-005',
                'marque'           => 'Dell',
                'modele'           => 'Inspiron 15',
                'numero_serie'     => 'DL-INS-TN-005',
                'date_acquisition' => '2022-08-01',
                'statut'           => 'En maintenance',
                'id_utilisateur'   => $employes[4]->id,
            ]),
            Equipement::create([
                'nom'              => 'Unité centrale HP — Comptabilité',
                'categorie'        => 'Unité centrale',
                'description'      => 'Poste fixe du bureau Comptabilité.',
                'code_inventaire'  => 'UC-001',
                'marque'           => 'HP',
                'modele'           => 'ProDesk 400 G7',
                'numero_serie'     => 'HP-PD400-TN-001',
                'date_acquisition' => '2021-04-12',
                'statut'           => 'En service',
                'id_utilisateur'   => $employes[4]->id,
            ]),
            Equipement::create([
                'nom'              => 'Unité centrale Lenovo — réserve',
                'categorie'        => 'Unité centrale',
                'description'      => 'Poste fixe de remplacement non affecté.',
                'code_inventaire'  => 'UC-002',
                'marque'           => 'Lenovo',
                'modele'           => 'ThinkCentre M720',
                'numero_serie'     => 'LN-M720-TN-002',
                'date_acquisition' => '2021-07-18',
                'statut'           => 'En panne',
                'id_utilisateur'   => null,
            ]),
            Equipement::create([
                'nom'              => 'Imprimante HP — Couloir RH',
                'categorie'        => 'Imprimante',
                'description'      => 'Imprimante réseau partagée du couloir RH.',
                'code_inventaire'  => 'IMP-001',
                'marque'           => 'HP',
                'modele'           => 'LaserJet Pro M404n',
                'numero_serie'     => 'HP-LJ404-TN-001',
                'date_acquisition' => '2020-09-15',
                'statut'           => 'En service',
                'id_utilisateur'   => null,
            ]),
            Equipement::create([
                'nom'              => 'Imprimante Canon — Reprografie',
                'categorie'        => 'Imprimante',
                'description'      => 'Copieur-imprimante multifonction de la reprographie.',
                'code_inventaire'  => 'IMP-002',
                'marque'           => 'Canon',
                'modele'           => 'imageRUNNER 2206',
                'numero_serie'     => 'CN-IR2206-TN-002',
                'date_acquisition' => '2021-11-30',
                'statut'           => 'En maintenance',
                'id_utilisateur'   => null,
            ]),
            Equipement::create([
                'nom'              => 'Imprimante Brother — Production',
                'categorie'        => 'Imprimante',
                'description'      => 'Imprimante laser du bureau Production.',
                'code_inventaire'  => 'IMP-003',
                'marque'           => 'Brother',
                'modele'           => 'HL-L2350DW',
                'numero_serie'     => 'BR-HL2350-TN-003',
                'date_acquisition' => '2022-05-10',
                'statut'           => 'En panne',
                'id_utilisateur'   => null,
            ]),
            Equipement::create([
                'nom'              => 'Routeur Cisco — Bâtiment A',
                'categorie'        => 'Routeur',
                'description'      => 'Routeur principal desservant le bâtiment A.',
                'code_inventaire'  => 'RT-001',
                'marque'           => 'Cisco',
                'modele'           => 'RV340',
                'numero_serie'     => 'CS-RV340-TN-001',
                'date_acquisition' => '2020-01-20',
                'statut'           => 'En service',
                'id_utilisateur'   => null,
            ]),
            Equipement::create([
                'nom'              => 'Routeur TP-Link — Bâtiment B',
                'categorie'        => 'Routeur',
                'description'      => 'Routeur secondaire desservant le bâtiment B.',
                'code_inventaire'  => 'RT-002',
                'marque'           => 'TP-Link',
                'modele'           => 'TL-ER7206',
                'numero_serie'     => 'TP-ER7206-TN-002',
                'date_acquisition' => '2021-03-05',
                'statut'           => 'En service',
                'id_utilisateur'   => null,
            ]),
        ];

        // ----------------------------------------------------------------
        // 3. Demandes d'intervention (15 réparties sur 3 semaines)
        // ----------------------------------------------------------------

        $maintenant = now();

        $interventions = [
            [
                'titre'          => "Imprimante IMP-001 hors ligne — département RH",
                'description'    => "L'imprimante HP LaserJet du couloir RH n'apparaît plus dans les périphériques réseau. Plusieurs employés ne peuvent plus imprimer leurs documents.",
                'priorite'       => 'Haute',
                'statut'         => 'Terminée',
                'date_creation'  => $maintenant->copy()->subDays(21),
                'date_resolution'=> $maintenant->copy()->subDays(19),
                'id_demandeur'   => $employes[0]->id,
                'id_technicien'  => $tech1->id,
                'id_equipement'  => $equipements[7]->id,
            ],
            [
                'titre'          => "Mot de passe oublié — accès impossible au poste",
                'description'    => "Hugo Demo a oublié son mot de passe Windows et ne peut plus se connecter à son poste de travail depuis ce matin.",
                'priorite'       => 'Moyenne',
                'statut'         => 'Terminée',
                'date_creation'  => $maintenant->copy()->subDays(20),
                'date_resolution'=> $maintenant->copy()->subDays(19),
                'id_demandeur'   => $employes[1]->id,
                'id_technicien'  => $tech2->id,
                'id_equipement'  => $equipements[1]->id,
            ],
            [
                'titre'          => "PC portable très lent au démarrage",
                'description'    => "Le ThinkPad E15 de Lina Demo prend plus de 15 minutes pour démarrer depuis une semaine. Plusieurs applications se bloquent au lancement.",
                'priorite'       => 'Moyenne',
                'statut'         => 'Terminée',
                'date_creation'  => $maintenant->copy()->subDays(19),
                'date_resolution'=> $maintenant->copy()->subDays(16),
                'id_demandeur'   => $employes[2]->id,
                'id_technicien'  => $tech1->id,
                'id_equipement'  => $equipements[2]->id,
            ],
            [
                'titre'          => "Écran noir après veille — UC Comptabilité",
                'description'    => "L'unité centrale HP ProDesk du bureau de Sofia Demo affiche un écran noir après chaque mise en veille. Redémarrage forcé nécessaire.",
                'priorite'       => 'Faible',
                'statut'         => 'Terminée',
                'date_creation'  => $maintenant->copy()->subDays(18),
                'date_resolution'=> $maintenant->copy()->subDays(17),
                'id_demandeur'   => $employes[4]->id,
                'id_technicien'  => $tech2->id,
                'id_equipement'  => $equipements[5]->id,
            ],
            [
                'titre'          => "Réseau Wi-Fi instable — salle de réunion",
                'description'    => "La connexion Wi-Fi dans la salle de réunion se coupe toutes les 10–15 minutes. Les réunions en visioconférence sont perturbées.",
                'priorite'       => 'Haute',
                'statut'         => 'Terminée',
                'date_creation'  => $maintenant->copy()->subDays(17),
                'date_resolution'=> $maintenant->copy()->subDays(15),
                'id_demandeur'   => $employes[3]->id,
                'id_technicien'  => $tech1->id,
                'id_equipement'  => $equipements[11]->id,
            ],
            [
                'titre'          => "Impossible d'ouvrir les fichiers Excel",
                'description'    => "Microsoft Excel plante systématiquement à l'ouverture de fichiers .xlsx sur le poste de Sofia Demo. Message d'erreur : « Mémoire insuffisante ».",
                'priorite'       => 'Haute',
                'statut'         => 'Terminée',
                'date_creation'  => $maintenant->copy()->subDays(14),
                'date_resolution'=> $maintenant->copy()->subDays(12),
                'id_demandeur'   => $employes[4]->id,
                'id_technicien'  => $tech2->id,
                'id_equipement'  => $equipements[4]->id,
            ],
            [
                'titre'          => "Imprimante Canon IMP-002 bourrage papier répété",
                'description'    => "L'imprimante Canon de la reprographie présente des bourrages papier à répétition (3 fois par jour). Problème mécanique probable.",
                'priorite'       => 'Critique',
                'statut'         => 'En cours',
                'date_creation'  => $maintenant->copy()->subDays(13),
                'date_resolution'=> null,
                'id_demandeur'   => $employes[2]->id,
                'id_technicien'  => $tech1->id,
                'id_equipement'  => $equipements[8]->id,
            ],
            [
                'titre'          => "Accès VPN refusé — télétravail bloqué",
                'description'    => "Omar Demo ne parvient pas à se connecter au VPN de l'entreprise depuis son domicile. Erreur 619 : connexion refusée par le serveur.",
                'priorite'       => 'Haute',
                'statut'         => 'En cours',
                'date_creation'  => $maintenant->copy()->subDays(12),
                'date_resolution'=> null,
                'id_demandeur'   => $employes[3]->id,
                'id_technicien'  => $tech2->id,
                'id_equipement'  => null,
            ],
            [
                'titre'          => "Clavier sans réponse intermittente — poste Logistique",
                'description'    => "Le clavier du poste de Omar Demo présente des touches qui ne répondent plus par intermittence (surtout les touches chiffres).",
                'priorite'       => 'Faible',
                'statut'         => 'Terminée',
                'date_creation'  => $maintenant->copy()->subDays(11),
                'date_resolution'=> $maintenant->copy()->subDays(10),
                'id_demandeur'   => $employes[3]->id,
                'id_technicien'  => $tech1->id,
                'id_equipement'  => $equipements[3]->id,
            ],
            [
                'titre'          => "Mise à jour Windows bloquée à 35 %",
                'description'    => "La mise à jour Windows 11 se bloque à 35 % et provoque un redémarrage en boucle sur l'UC-002 du service Comptabilité.",
                'priorite'       => 'Critique',
                'statut'         => 'Terminée',
                'date_creation'  => $maintenant->copy()->subDays(10),
                'date_resolution'=> $maintenant->copy()->subDays(8),
                'id_demandeur'   => $employes[1]->id,
                'id_technicien'  => $tech2->id,
                'id_equipement'  => $equipements[6]->id,
            ],
            [
                'titre'          => "Écran noir après mise en veille — poste Comptabilité",
                'description'    => "Le poste de Hugo Demo affiche un écran noir après chaque mise en veille depuis hier matin. Le problème persiste après redémarrage.",
                'priorite'       => 'Moyenne',
                'statut'         => 'En cours',
                'date_creation'  => $maintenant->copy()->subDays(7),
                'date_resolution'=> null,
                'id_demandeur'   => $employes[1]->id,
                'id_technicien'  => $tech1->id,
                'id_equipement'  => $equipements[5]->id,
            ],
            [
                'titre'          => "Logiciel de comptabilité refuse de démarrer",
                'description'    => "Le logiciel Sage Compta affiche « Licence non valide » et refuse de s'ouvrir sur le poste de Sofia Demo depuis la mise à jour d'hier.",
                'priorite'       => 'Critique',
                'statut'         => 'En attente',
                'date_creation'  => $maintenant->copy()->subDays(6),
                'date_resolution'=> null,
                'id_demandeur'   => $employes[4]->id,
                'id_technicien'  => null,
                'id_equipement'  => $equipements[4]->id,
            ],
            [
                'titre'          => "Routeur RT-001 — perte de paquets",
                'description'    => "Des lenteurs réseau importantes sont signalées dans tout le bâtiment A. Des tests de ping montrent une perte de paquets de 30 % sur le routeur Cisco RT-001.",
                'priorite'       => 'Critique',
                'statut'         => 'En cours',
                'date_creation'  => $maintenant->copy()->subDays(5),
                'date_resolution'=> null,
                'id_demandeur'   => $employes[0]->id,
                'id_technicien'  => $tech1->id,
                'id_equipement'  => $equipements[10]->id,
            ],
            [
                'titre'          => "Accès messagerie Outlook impossible",
                'description'    => "Emma Demo ne peut pas ouvrir Outlook. Le message « Profil non trouvé » s'affiche à chaque tentative. Accès webmail fonctionnel.",
                'priorite'       => 'Haute',
                'statut'         => 'En attente',
                'date_creation'  => $maintenant->copy()->subDays(5),
                'date_resolution'=> null,
                'id_demandeur'   => $employes[0]->id,
                'id_technicien'  => null,
                'id_equipement'  => $equipements[0]->id,
            ],
            [
                'titre'          => "Imprimante Brother IMP-003 hors ligne",
                'description'    => "L'imprimante Brother HL-L2350DW du bureau Production est signalée hors ligne depuis ce matin. Elle ne répond pas aux commandes d'impression.",
                'priorite'       => 'Haute',
                'statut'         => 'En attente',
                'date_creation'  => $maintenant->copy()->subDays(4),
                'date_resolution'=> null,
                'id_demandeur'   => $employes[2]->id,
                'id_technicien'  => null,
                'id_equipement'  => $equipements[9]->id,
            ],
        ];

        $interventionModels = [];
        foreach ($interventions as $data) {
            // date_creation est renseignée à l'insertion : la colonne « Créée le »
            // affiche d'emblée la date métier, sans dépendre d'un UPDATE
            // ultérieur ni de created_at.
            $interventionModels[] = Intervention::create($data);
        }

        // ----------------------------------------------------------------
        // 4. Actions techniques (3, sur des interventions en cours ou terminées)
        // ----------------------------------------------------------------

        InterventionAction::create([
            'id_intervention'    => $interventionModels[2]->id,
            'id_utilisateur'     => $tech1->id,
            'description_action' => "Désactivation des programmes inutiles au démarrage et nettoyage du disque. Temps de démarrage réduit à 1 min 20.",
            'date_intervention'  => $maintenant->copy()->subDays(17)->addHours(2),
        ]);

        InterventionAction::create([
            'id_intervention'    => $interventionModels[6]->id,
            'id_utilisateur'     => $tech1->id,
            'description_action' => "Nettoyage des rouleaux et inspection du circuit papier. Attente pièce de rechange.",
            'date_intervention'  => $maintenant->copy()->subDays(11)->addHours(2),
        ]);

        InterventionAction::create([
            'id_intervention'    => $interventionModels[5]->id,
            'id_utilisateur'     => $tech2->id,
            'description_action' => "Remplacement du module mémoire défectueux et réparation de l'installation Office 365.",
            'date_intervention'  => $maintenant->copy()->subDays(13)->addHours(4),
        ]);

        // ----------------------------------------------------------------
        // 5. Base de connaissances (4 articles)
        // ----------------------------------------------------------------

        BaseDeConnaissance::create([
            'titre'     => "Imprimante hors ligne",
            'categorie' => 'Imprimante',
            'probleme'  => "L'imprimante n'apparaît pas dans la liste des périphériques ou affiche le statut « Hors ligne » alors qu'elle est allumée.",
            'solution'  => "1. Vérifier que le câble réseau ou USB est correctement branché.\n2. Redémarrer l'imprimante et attendre 30 secondes.\n3. Ouvrir « Paramètres > Périphériques > Imprimantes et scanners ».\n4. Cliquer sur l'imprimante > « Ouvrir la file d'attente » > « Imprimante » > décocher « Utiliser l'imprimante hors connexion ».\n5. Si le problème persiste, supprimer le périphérique et le réinstaller depuis le pilote officiel constructeur.",
            'id_auteur' => $admin->id,
        ]);

        BaseDeConnaissance::create([
            'titre'     => "Mot de passe oublié",
            'categorie' => 'Système',
            'probleme'  => "Un employé ne se souvient plus de son mot de passe Windows et ne peut plus accéder à sa session.",
            'solution'  => "1. Contacter le service informatique via ce portail pour créer une demande d'intervention.\n2. Le technicien réinitialise le mot de passe via la console Active Directory.\n3. Un mot de passe temporaire est communiqué à l'employé par un canal sécurisé.\n4. L'employé doit obligatoirement changer son mot de passe à la première connexion.",
            'id_auteur' => $admin->id,
        ]);

        BaseDeConnaissance::create([
            'titre'     => "PC lent au démarrage",
            'categorie' => 'Système',
            'probleme'  => "L'ordinateur met plus de 5 minutes pour être utilisable après l'allumage. Les applications mettent du temps à s'ouvrir.",
            'solution'  => "1. Ouvrir le Gestionnaire des tâches (Ctrl+Maj+Échap) > onglet « Démarrage ».\n2. Désactiver les programmes non essentiels au démarrage (clic droit > Désactiver).\n3. Vider le dossier %temp% et la corbeille.\n4. Vérifier l'espace disque : garder au minimum 15 % d'espace libre.\n5. Si le problème persiste, contacter le support pour vérifier la RAM et le disque dur.",
            'id_auteur' => $admin->id,
        ]);

        BaseDeConnaissance::create([
            'titre'     => "Accès VPN — configuration et dépannage",
            'categorie' => 'Réseau',
            'probleme'  => "Impossible de se connecter au réseau de l'entreprise depuis l'extérieur via le VPN (Cisco AnyConnect). Erreur 619 ou connexion qui échoue.",
            'solution'  => "1. Vérifier que la connexion Internet locale fonctionne.\n2. S'assurer que Cisco AnyConnect est installé (version >= 4.10).\n3. Adresse du serveur VPN : vpn.entreprise.local — Port : 443.\n4. Saisir vos identifiants de domaine (même login/mot de passe que Windows).\n5. En cas d'échec persistant, créer une demande d'intervention avec une capture d'écran de l'erreur.",
            'id_auteur' => $admin->id,
        ]);
    }

    /**
     * Lit et valide le mot de passe des comptes de démonstration.
     */
    private function demoPassword(): string
    {
        $password = config('app.demo_password');

        if (! is_string($password) || strlen($password) < 12) {
            throw new \RuntimeException(
                'Définissez DEMO_PASSWORD avec au moins 12 caractères dans .env avant de lancer le seeder de démonstration.'
            );
        }

        return $password;
    }
}
