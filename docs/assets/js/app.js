(function () {
    'use strict';

    const STORAGE_KEY = 'cofat-demo-state-v1';
    const ROLES = ['Administrateur', 'Technicien', 'Employé'];
    const PRIORITES = ['Faible', 'Moyenne', 'Haute', 'Critique'];
    const STATUTS = ['En attente', 'En cours', 'Terminée'];
    const TRANSITIONS = {
        'En attente': ['En cours'],
        'En cours': ['Terminée'],
        'Terminée': []
    };
    const EQUIPEMENT_STATUTS = ['En service', 'En panne', 'En maintenance', 'Réformé'];
    const EQUIPEMENT_CATEGORIES = [
        'Ordinateur portable', 'Unité centrale', 'Imprimante', 'Routeur', 'Moniteur',
        'Serveur', 'Onduleur', 'Téléphone', 'Autre'
    ];
    const KB_CATEGORIES = ['Général', 'Matériel', 'Réseau', 'Système', 'Logiciel', 'Messagerie', 'Imprimante', 'Sécurité', 'Autre'];
    const MONTHS_SHORT = ['janv.', 'févr.', 'mars', 'avr.', 'mai', 'juin', 'juil.', 'août', 'sept.', 'oct.', 'nov.', 'déc.'];

    const ICONS = {
        dashboard: '<rect width="7" height="9" x="3" y="3" rx="1"/><rect width="7" height="5" x="14" y="3" rx="1"/><rect width="7" height="9" x="14" y="12" rx="1"/><rect width="7" height="5" x="3" y="16" rx="1"/>',
        clipboard: '<rect width="8" height="4" x="8" y="2" rx="1" ry="1"/><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/><path d="M12 11h4"/><path d="M12 16h4"/><path d="M8 11h.01"/><path d="M8 16h.01"/>',
        'clipboard-check': '<rect width="8" height="4" x="8" y="2" rx="1"/><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/><path d="m9 14 2 2 4-4"/>',
        users: '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>',
        monitor: '<rect width="20" height="14" x="2" y="3" rx="2"/><line x1="8" x2="16" y1="21" y2="21"/><line x1="12" x2="12" y1="17" y2="21"/>',
        book: '<path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/>',
        plus: '<path d="M5 12h14"/><path d="M12 5v14"/>',
        menu: '<line x1="4" x2="20" y1="12" y2="12"/><line x1="4" x2="20" y1="6" y2="6"/><line x1="4" x2="20" y1="18" y2="18"/>',
        x: '<path d="M18 6 6 18"/><path d="m6 6 12 12"/>',
        logout: '<path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" x2="9" y1="12" y2="12"/>',
        refresh: '<path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/><path d="M3 3v5h5"/>',
        search: '<circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/>',
        eye: '<path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/>',
        pencil: '<path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/><path d="m15 5 4 4"/>',
        trash: '<path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/><line x1="10" x2="10" y1="11" y2="17"/><line x1="14" x2="14" y1="11" y2="17"/>',
        'chevron-right': '<path d="m9 18 6-6-6-6"/>',
        'arrow-right': '<path d="M5 12h14"/><path d="m12 5 7 7-7 7"/>',
        'arrow-left': '<path d="M19 12H5"/><path d="m12 19-7-7 7-7"/>',
        check: '<path d="M20 6 9 17l-5-5"/>',
        'check-circle': '<path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/>',
        clock: '<circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>',
        'alert-circle': '<circle cx="12" cy="12" r="10"/><line x1="12" x2="12" y1="8" y2="12"/><line x1="12" x2="12.01" y1="16" y2="16"/>',
        'alert-triangle': '<path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/><path d="M12 9v4"/><path d="M12 17h.01"/>',
        info: '<circle cx="12" cy="12" r="10"/><path d="M12 16v-4"/><path d="M12 8h.01"/>',
        shield: '<path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/><path d="m9 12 2 2 4-4"/>',
        lock: '<rect width="18" height="11" x="3" y="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>',
        printer: '<polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect width="12" height="8" x="6" y="14"/>',
        laptop: '<path d="M20 16V7a2 2 0 0 0-2-2H6a2 2 0 0 0-2 2v9m16 0H4m16 0 1.28 2.55a1 1 0 0 1-.9 1.45H3.62a1 1 0 0 1-.9-1.45L4 16"/>',
        wifi: '<path d="M5 12.55a11 11 0 0 1 14.08 0"/><path d="M1.42 9a16 16 0 0 1 21.16 0"/><path d="M8.53 16.11a6 6 0 0 1 6.95 0"/><line x1="12" x2="12.01" y1="20" y2="20"/>',
        server: '<rect width="20" height="8" x="2" y="2" rx="2" ry="2"/><rect width="20" height="8" x="2" y="14" rx="2" ry="2"/><line x1="6" x2="6.01" y1="6" y2="6"/><line x1="6" x2="6.01" y1="18" y2="18"/>',
        cpu: '<rect width="16" height="16" x="4" y="4" rx="2"/><rect width="6" height="6" x="9" y="9" rx="1"/><path d="M15 2v2"/><path d="M15 20v2"/><path d="M2 15h2"/><path d="M2 9h2"/><path d="M20 15h2"/><path d="M20 9h2"/><path d="M9 2v2"/><path d="M9 20v2"/>',
        smartphone: '<rect width="14" height="20" x="5" y="2" rx="2" ry="2"/><path d="M12 18h.01"/>',
        box: '<path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/><path d="m3.3 7 8.7 5 8.7-5"/><path d="M12 22V12"/>',
        zap: '<path d="M13 2 3 14h9l-1 8 10-12h-9l1-8z"/>',
        calendar: '<path d="M8 2v4"/><path d="M16 2v4"/><rect width="18" height="18" x="3" y="4" rx="2"/><path d="M3 10h18"/>',
        user: '<path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>',
        mail: '<rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>',
        building: '<rect width="16" height="20" x="4" y="2" rx="2" ry="2"/><path d="M9 22v-4h6v4"/><path d="M8 6h.01"/><path d="M16 6h.01"/><path d="M12 6h.01"/><path d="M12 10h.01"/><path d="M12 14h.01"/><path d="M16 10h.01"/><path d="M16 14h.01"/><path d="M8 10h.01"/><path d="M8 14h.01"/>',
        'bar-chart': '<line x1="12" x2="12" y1="20" y2="10"/><line x1="18" x2="18" y1="20" y2="4"/><line x1="6" x2="6" y1="20" y2="16"/>',
        'pie-chart': '<path d="M21.21 15.89A10 10 0 1 1 8 2.83"/><path d="M22 12A10 10 0 0 0 12 2v10z"/>',
        activity: '<path d="M22 12h-4l-3 9L9 3l-3 9H2"/>',
        trending: '<polyline points="22 7 13.5 15.5 8.5 10.5 2 17"/><polyline points="16 7 22 7 22 13"/>',
        ticket: '<path d="M2 9a3 3 0 0 1 0 6v2a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-2a3 3 0 0 1 0-6V7a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2Z"/><path d="M13 5v2"/><path d="M13 17v2"/><path d="M13 11v2"/>',
        wrench: '<path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/>',
        send: '<path d="m22 2-7 20-4-9-9-4Z"/><path d="M22 2 11 13"/>',
        help: '<circle cx="12" cy="12" r="10"/><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/><path d="M12 17h.01"/>',
        sparkles: '<path d="m12 3-1.912 5.813a2 2 0 0 1-1.275 1.275L3 12l5.813 1.912a2 2 0 0 1 1.275 1.275L12 21l1.912-5.813a2 2 0 0 1 1.275-1.275L21 12l-5.813-1.912a2 2 0 0 1-1.275-1.275L12 3Z"/><path d="M5 3v4"/><path d="M19 17v4"/><path d="M3 5h4"/><path d="M17 19h4"/>',
        headphones: '<path d="M3 14h3a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-7a9 9 0 0 1 18 0v7a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3"/>',
        lightbulb: '<path d="M15 14c.2-1 .7-1.7 1.5-2.5 1-.9 1.5-2.2 1.5-3.5A6 6 0 0 0 6 8c0 1 .2 2.2 1.5 3.5.7.7 1.3 1.5 1.5 2.5"/><path d="M9 18h6"/><path d="M10 22h4"/>',
        external: '<path d="M15 3h6v6"/><path d="M10 14 21 3"/><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/>',
        filter: '<polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"/>',
        key: '<circle cx="7.5" cy="15.5" r="5.5"/><path d="m21 2-9.6 9.6"/><path d="m15.5 7.5 3 3L22 7l-3-3"/>',
        message: '<path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>',
        inbox: '<polyline points="22 12 16 12 14 15 10 15 8 12 2 12"/><path d="M5.45 5.11 2 12v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-6l-3.45-6.89A2 2 0 0 0 16.76 4H7.24a2 2 0 0 0-1.79 1.11z"/>',
        archive: '<rect width="20" height="5" x="2" y="3" rx="1"/><path d="M4 8v11a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8"/><path d="M10 12h4"/>',
        home: '<path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/>'
    };

    const CATEGORY_ICON = {
        'Ordinateur portable': 'laptop',
        'Unité centrale': 'cpu',
        'Imprimante': 'printer',
        'Routeur': 'wifi',
        'Moniteur': 'monitor',
        'Serveur': 'server',
        'Onduleur': 'zap',
        'Téléphone': 'smartphone',
        'Autre': 'box'
    };

    const CATEGORY_TONE = {
        'Ordinateur portable': 'blue',
        'Unité centrale': 'purple',
        'Imprimante': 'amber',
        'Routeur': 'green',
        'Moniteur': 'blue',
        'Serveur': 'purple',
        'Onduleur': 'amber',
        'Téléphone': 'green',
        'Autre': 'gray'
    };

    const KB_TONE = {
        'Général': 'gray',
        'Matériel': 'green',
        'Réseau': 'blue',
        'Système': 'purple',
        'Logiciel': 'blue',
        'Messagerie': 'purple',
        'Imprimante': 'amber',
        'Sécurité': 'red',
        'Autre': 'gray'
    };

    let state = null;
    let pendingConfirm = null;
    let activeCharts = [];
    const ui = {
        filters: defaultFilters(),
        lastPathKey: null
    };

    function defaultFilters() {
        return {
            supervision: { q: '', statut: '', priorite: '', technicien: '', departement: '' },
            mine: { q: '', statut: '', priorite: '', sort: 'date_desc' },
            tech: { q: '', statut: '', priorite: '', sort: 'date_desc' },
            users: { q: '', role: '' },
            equipment: { q: '', statut: '', categorie: '' },
            kb: { q: '', category: 'Toutes' }
        };
    }

    function dateDaysAgo(days, hour = 9, minute = 0) {
        const date = new Date();
        date.setDate(date.getDate() - days);
        date.setHours(hour, minute, 0, 0);
        return date.toISOString();
    }

    function seedState() {
        return {
            version: 1,
            currentUserId: null,
            users: [
                { id: 1, nom: 'Demo', prenom: 'Admin', email: 'admin@demo.local', role: 'Administrateur', departement: 'Informatique' },
                { id: 2, nom: 'Demo', prenom: 'Lucas', email: 'tech@demo.local', role: 'Technicien', departement: 'Informatique' },
                { id: 3, nom: 'Demo', prenom: 'Ines', email: 'tech2@demo.local', role: 'Technicien', departement: 'Informatique' },
                { id: 4, nom: 'Demo', prenom: 'Emma', email: 'employe@demo.local', role: 'Employé', departement: 'RH' },
                { id: 5, nom: 'Demo', prenom: 'Hugo', email: 'employe2@demo.local', role: 'Employé', departement: 'Comptabilité' },
                { id: 6, nom: 'Demo', prenom: 'Lina', email: 'employe3@demo.local', role: 'Employé', departement: 'Production' },
                { id: 7, nom: 'Demo', prenom: 'Omar', email: 'employe4@demo.local', role: 'Employé', departement: 'Logistique' },
                { id: 8, nom: 'Demo', prenom: 'Sofia', email: 'employe5@demo.local', role: 'Employé', departement: 'Informatique' }
            ],
            equipements: [
                { id: 1, nom: 'Portable Dell — Emma Demo', categorie: 'Ordinateur portable', description: 'Poste de travail nomade affecté au service RH.', code_inventaire: 'PC-PORT-001', marque: 'Dell', modele: 'Latitude 5520', numero_serie: 'DL5520-TN-001', date_acquisition: '2023-01-15', statut: 'En service', id_utilisateur: 4 },
                { id: 2, nom: 'Portable HP — Hugo Demo', categorie: 'Ordinateur portable', description: 'Poste de travail nomade affecté à la Comptabilité.', code_inventaire: 'PC-PORT-002', marque: 'HP', modele: 'EliteBook 840', numero_serie: 'HP840-TN-002', date_acquisition: '2023-03-10', statut: 'En service', id_utilisateur: 5 },
                { id: 3, nom: 'Portable Lenovo — Lina Demo', categorie: 'Ordinateur portable', description: 'Poste de travail nomade affecté à la Production.', code_inventaire: 'PC-PORT-003', marque: 'Lenovo', modele: 'ThinkPad E15', numero_serie: 'LN-E15-TN-003', date_acquisition: '2022-11-20', statut: 'En panne', id_utilisateur: 6 },
                { id: 4, nom: 'Portable Asus — Omar Demo', categorie: 'Ordinateur portable', description: 'Poste de travail nomade affecté à la Logistique.', code_inventaire: 'PC-PORT-004', marque: 'Asus', modele: 'ExpertBook B1', numero_serie: 'AS-B1-TN-004', date_acquisition: '2023-06-05', statut: 'En service', id_utilisateur: 7 },
                { id: 5, nom: 'Portable Dell — Sofia Demo', categorie: 'Ordinateur portable', description: 'Poste de travail nomade affecté au service Informatique.', code_inventaire: 'PC-PORT-005', marque: 'Dell', modele: 'Inspiron 15', numero_serie: 'DL-INS-TN-005', date_acquisition: '2022-08-01', statut: 'En maintenance', id_utilisateur: 8 },
                { id: 6, nom: 'Unité centrale HP — Comptabilité', categorie: 'Unité centrale', description: 'Poste fixe du bureau Comptabilité.', code_inventaire: 'UC-001', marque: 'HP', modele: 'ProDesk 400 G7', numero_serie: 'HP-PD400-TN-001', date_acquisition: '2021-04-12', statut: 'En service', id_utilisateur: 8 },
                { id: 7, nom: 'Unité centrale Lenovo — réserve', categorie: 'Unité centrale', description: 'Poste fixe de remplacement non affecté.', code_inventaire: 'UC-002', marque: 'Lenovo', modele: 'ThinkCentre M720', numero_serie: 'LN-M720-TN-002', date_acquisition: '2021-07-18', statut: 'En panne', id_utilisateur: null },
                { id: 8, nom: 'Imprimante HP — Couloir RH', categorie: 'Imprimante', description: 'Imprimante réseau partagée du couloir RH.', code_inventaire: 'IMP-001', marque: 'HP', modele: 'LaserJet Pro M404n', numero_serie: 'HP-LJ404-TN-001', date_acquisition: '2020-09-15', statut: 'En service', id_utilisateur: null },
                { id: 9, nom: 'Imprimante Canon — Reprografie', categorie: 'Imprimante', description: 'Copieur-imprimante multifonction de la reprographie.', code_inventaire: 'IMP-002', marque: 'Canon', modele: 'imageRUNNER 2206', numero_serie: 'CN-IR2206-TN-002', date_acquisition: '2021-11-30', statut: 'En maintenance', id_utilisateur: null },
                { id: 10, nom: 'Imprimante Brother — Production', categorie: 'Imprimante', description: 'Imprimante laser du bureau Production.', code_inventaire: 'IMP-003', marque: 'Brother', modele: 'HL-L2350DW', numero_serie: 'BR-HL2350-TN-003', date_acquisition: '2022-05-10', statut: 'En panne', id_utilisateur: null },
                { id: 11, nom: 'Routeur Cisco — Bâtiment A', categorie: 'Routeur', description: 'Routeur principal desservant le bâtiment A.', code_inventaire: 'RT-001', marque: 'Cisco', modele: 'RV340', numero_serie: 'CS-RV340-TN-001', date_acquisition: '2020-01-20', statut: 'En service', id_utilisateur: null },
                { id: 12, nom: 'Routeur TP-Link — Bâtiment B', categorie: 'Routeur', description: 'Routeur secondaire desservant le bâtiment B.', code_inventaire: 'RT-002', marque: 'TP-Link', modele: 'TL-ER7206', numero_serie: 'TP-ER7206-TN-002', date_acquisition: '2021-03-05', statut: 'En service', id_utilisateur: null }
            ],
            interventions: [
                {
                    id: 1,
                    titre: 'Imprimante IMP-001 hors ligne — département RH',
                    description: "L'imprimante HP LaserJet du couloir RH n'apparaît plus dans les périphériques réseau. Plusieurs employés ne peuvent plus imprimer leurs documents.",
                    priorite: 'Haute',
                    statut: 'Terminée',
                    date_creation: dateDaysAgo(21),
                    date_resolution: dateDaysAgo(19, 16, 30),
                    id_demandeur: 4,
                    id_technicien: 2,
                    id_equipement: 8
                },
                {
                    id: 2,
                    titre: 'Mot de passe oublié — accès impossible au poste',
                    description: "Hugo Demo a oublié son mot de passe Windows et ne peut plus se connecter à son poste de travail depuis ce matin.",
                    priorite: 'Moyenne',
                    statut: 'Terminée',
                    date_creation: dateDaysAgo(20),
                    date_resolution: dateDaysAgo(19, 11, 15),
                    id_demandeur: 5,
                    id_technicien: 3,
                    id_equipement: 2
                },
                {
                    id: 3,
                    titre: 'PC portable très lent au démarrage',
                    description: "Le ThinkPad E15 de Lina Demo prend plus de 15 minutes pour démarrer depuis une semaine. Plusieurs applications se bloquent au lancement.",
                    priorite: 'Moyenne',
                    statut: 'Terminée',
                    date_creation: dateDaysAgo(19),
                    date_resolution: dateDaysAgo(16, 15, 0),
                    id_demandeur: 6,
                    id_technicien: 2,
                    id_equipement: 3
                },
                {
                    id: 4,
                    titre: 'Écran noir après veille — UC Comptabilité',
                    description: "L'unité centrale HP ProDesk du bureau de Sofia Demo affiche un écran noir après chaque mise en veille. Redémarrage forcé nécessaire.",
                    priorite: 'Faible',
                    statut: 'Terminée',
                    date_creation: dateDaysAgo(18),
                    date_resolution: dateDaysAgo(17, 14, 20),
                    id_demandeur: 8,
                    id_technicien: 3,
                    id_equipement: 6
                },
                {
                    id: 5,
                    titre: 'Réseau Wi-Fi instable — salle de réunion',
                    description: "La connexion Wi-Fi dans la salle de réunion se coupe toutes les 10–15 minutes. Les réunions en visioconférence sont perturbées.",
                    priorite: 'Haute',
                    statut: 'Terminée',
                    date_creation: dateDaysAgo(17),
                    date_resolution: dateDaysAgo(15, 17, 10),
                    id_demandeur: 7,
                    id_technicien: 2,
                    id_equipement: 12
                },
                {
                    id: 6,
                    titre: "Impossible d'ouvrir les fichiers Excel",
                    description: "Microsoft Excel plante systématiquement à l'ouverture de fichiers .xlsx sur le poste de Sofia Demo. Message d'erreur : « Mémoire insuffisante ».",
                    priorite: 'Haute',
                    statut: 'Terminée',
                    date_creation: dateDaysAgo(14),
                    date_resolution: dateDaysAgo(12, 16, 45),
                    id_demandeur: 8,
                    id_technicien: 3,
                    id_equipement: 5
                },
                {
                    id: 7,
                    titre: 'Imprimante Canon IMP-002 bourrage papier répété',
                    description: "L'imprimante Canon de la reprographie présente des bourrages papier à répétition (3 fois par jour). Problème mécanique probable.",
                    priorite: 'Critique',
                    statut: 'En cours',
                    date_creation: dateDaysAgo(13),
                    date_resolution: null,
                    id_demandeur: 6,
                    id_technicien: 2,
                    id_equipement: 9
                },
                {
                    id: 8,
                    titre: 'Accès VPN refusé — télétravail bloqué',
                    description: "Omar Demo ne parvient pas à se connecter au VPN de l'entreprise depuis son domicile. Erreur 619 : connexion refusée par le serveur.",
                    priorite: 'Haute',
                    statut: 'En cours',
                    date_creation: dateDaysAgo(12),
                    date_resolution: null,
                    id_demandeur: 7,
                    id_technicien: 3,
                    id_equipement: null
                },
                {
                    id: 9,
                    titre: 'Clavier sans réponse intermittente — poste Logistique',
                    description: "Le clavier du poste de Omar Demo présente des touches qui ne répondent plus par intermittence (surtout les touches chiffres).",
                    priorite: 'Faible',
                    statut: 'Terminée',
                    date_creation: dateDaysAgo(11),
                    date_resolution: dateDaysAgo(10, 10, 30),
                    id_demandeur: 7,
                    id_technicien: 2,
                    id_equipement: 4
                },
                {
                    id: 10,
                    titre: 'Mise à jour Windows bloquée à 35 %',
                    description: "La mise à jour Windows 11 se bloque à 35 % et provoque un redémarrage en boucle sur l'UC-002 du service Comptabilité.",
                    priorite: 'Critique',
                    statut: 'Terminée',
                    date_creation: dateDaysAgo(10),
                    date_resolution: dateDaysAgo(8, 17, 0),
                    id_demandeur: 5,
                    id_technicien: 3,
                    id_equipement: 7
                },
                {
                    id: 11,
                    titre: 'Écran noir après mise en veille — poste Comptabilité',
                    description: "Le poste de Hugo Demo affiche un écran noir après chaque mise en veille depuis hier matin. Le problème persiste après redémarrage.",
                    priorite: 'Moyenne',
                    statut: 'En cours',
                    date_creation: dateDaysAgo(7),
                    date_resolution: null,
                    id_demandeur: 5,
                    id_technicien: 2,
                    id_equipement: 6
                },
                {
                    id: 12,
                    titre: 'Logiciel de comptabilité refuse de démarrer',
                    description: "Le logiciel Sage Compta affiche « Licence non valide » et refuse de s'ouvrir sur le poste de Sofia Demo depuis la mise à jour d'hier.",
                    priorite: 'Critique',
                    statut: 'En attente',
                    date_creation: dateDaysAgo(6),
                    date_resolution: null,
                    id_demandeur: 8,
                    id_technicien: null,
                    id_equipement: 5
                },
                {
                    id: 13,
                    titre: 'Routeur RT-001 — perte de paquets',
                    description: "Des lenteurs réseau importantes sont signalées dans tout le bâtiment A. Des tests de ping montrent une perte de paquets de 30 % sur le routeur Cisco RT-001.",
                    priorite: 'Critique',
                    statut: 'En cours',
                    date_creation: dateDaysAgo(5),
                    date_resolution: null,
                    id_demandeur: 4,
                    id_technicien: 2,
                    id_equipement: 11
                },
                {
                    id: 14,
                    titre: 'Accès messagerie Outlook impossible',
                    description: "Emma Demo ne peut pas ouvrir Outlook. Le message « Profil non trouvé » s'affiche à chaque tentative. Accès webmail fonctionnel.",
                    priorite: 'Haute',
                    statut: 'En attente',
                    date_creation: dateDaysAgo(5, 11, 0),
                    date_resolution: null,
                    id_demandeur: 4,
                    id_technicien: null,
                    id_equipement: 1
                },
                {
                    id: 15,
                    titre: 'Imprimante Brother IMP-003 hors ligne',
                    description: "L'imprimante Brother HL-L2350DW du bureau Production est signalée hors ligne depuis ce matin. Elle ne répond pas aux commandes d'impression.",
                    priorite: 'Haute',
                    statut: 'En attente',
                    date_creation: dateDaysAgo(4),
                    date_resolution: null,
                    id_demandeur: 6,
                    id_technicien: null,
                    id_equipement: 10
                }
            ],
            actions: [
                {
                    id: 1,
                    id_intervention: 3,
                    id_utilisateur: 2,
                    description_action: 'Désactivation des programmes inutiles au démarrage et nettoyage du disque. Temps de démarrage réduit à 1 min 20.',
                    date_intervention: dateDaysAgo(17, 11, 20)
                },
                {
                    id: 2,
                    id_intervention: 7,
                    id_utilisateur: 2,
                    description_action: "Nettoyage des rouleaux et inspection du circuit papier. Attente pièce de rechange.",
                    date_intervention: dateDaysAgo(11, 11, 20)
                },
                {
                    id: 3,
                    id_intervention: 6,
                    id_utilisateur: 3,
                    description_action: "Remplacement du module mémoire défectueux et réparation de l'installation Office 365.",
                    date_intervention: dateDaysAgo(13, 13, 0)
                }
            ],
            articles: [
                {
                    id: 1,
                    titre: 'Imprimante hors ligne',
                    categorie: 'Imprimante',
                    probleme: "L'imprimante n'apparaît pas dans la liste des périphériques ou affiche le statut « Hors ligne » alors qu'elle est allumée.",
                    solution: "1. Vérifier que le câble réseau ou USB est correctement branché.\n2. Redémarrer l'imprimante et attendre 30 secondes.\n3. Ouvrir « Paramètres > Périphériques > Imprimantes et scanners ».\n4. Cliquer sur l'imprimante > « Ouvrir la file d'attente » > « Imprimante » > décocher « Utiliser l'imprimante hors connexion ».\n5. Si le problème persiste, supprimer le périphérique et le réinstaller depuis le pilote officiel constructeur.",
                    id_auteur: 1,
                    created_at: dateDaysAgo(17, 10, 0)
                },
                {
                    id: 2,
                    titre: 'Mot de passe oublié',
                    categorie: 'Système',
                    probleme: "Un employé ne se souvient plus de son mot de passe Windows et ne peut plus accéder à sa session.",
                    solution: "1. Contacter le service informatique via ce portail pour créer une demande d'intervention.\n2. Le technicien réinitialise le mot de passe via la console Active Directory.\n3. Un mot de passe temporaire est communiqué à l'employé par un canal sécurisé.\n4. L'employé doit obligatoirement changer son mot de passe à la première connexion.",
                    id_auteur: 1,
                    created_at: dateDaysAgo(14, 10, 0)
                },
                {
                    id: 3,
                    titre: 'PC lent au démarrage',
                    categorie: 'Système',
                    probleme: "L'ordinateur met plus de 5 minutes pour être utilisable après l'allumage. Les applications mettent du temps à s'ouvrir.",
                    solution: "1. Ouvrir le Gestionnaire des tâches (Ctrl+Maj+Échap) > onglet « Démarrage ».\n2. Désactiver les programmes non essentiels au démarrage (clic droit > Désactiver).\n3. Vider le dossier %temp% et la corbeille.\n4. Vérifier l'espace disque : garder au minimum 15 % d'espace libre.\n5. Si le problème persiste, contacter le support pour vérifier la RAM et le disque dur.",
                    id_auteur: 1,
                    created_at: dateDaysAgo(11, 10, 0)
                },
                {
                    id: 4,
                    titre: 'Accès VPN — configuration et dépannage',
                    categorie: 'Réseau',
                    probleme: "Impossible de se connecter au réseau de l'entreprise depuis l'extérieur via le VPN (Cisco AnyConnect). Erreur 619 ou connexion qui échoue.",
                    solution: "1. Vérifier que la connexion Internet locale fonctionne.\n2. S'assurer que Cisco AnyConnect est installé (version >= 4.10).\n3. Adresse du serveur VPN : vpn.entreprise.local — Port : 443.\n4. Saisir vos identifiants de domaine (même login/mot de passe que Windows).\n5. En cas d'échec persistant, créer une demande d'intervention avec une capture d'écran de l'erreur.",
                    id_auteur: 1,
                    created_at: dateDaysAgo(8, 10, 0)
                }
            ]
        };
    }

    function loadState() {
        try {
            const raw = localStorage.getItem(STORAGE_KEY);
            if (!raw) {
                return seedState();
            }
            const parsed = JSON.parse(raw);
            if (!parsed || !Array.isArray(parsed.users) || !Array.isArray(parsed.equipements) || !Array.isArray(parsed.interventions) || !Array.isArray(parsed.actions) || !Array.isArray(parsed.articles)) {
                return seedState();
            }
            parsed.currentUserId = parsed.users.some(function (user) {
                return user.id === parsed.currentUserId;
            }) ? parsed.currentUserId : null;
            return parsed;
        } catch (error) {
            return seedState();
        }
    }

    function saveState() {
        try {
            localStorage.setItem(STORAGE_KEY, JSON.stringify(state));
        } catch (error) {
            return;
        }
    }

    function esc(value) {
        return String(value == null ? '' : value).replace(/[&<>"']/g, function (char) {
            return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[char];
        });
    }

    function icon(name, size = 18, className = '') {
        const body = ICONS[name] || ICONS.info;
        return '<svg' + (className ? ' class="' + className + '"' : '') + ' width="' + size + '" height="' + size + '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' + body + '</svg>';
    }

    function fullName(user) {
        if (!user) {
            return '—';
        }
        return (user.prenom + ' ' + user.nom).trim();
    }

    function initials(user) {
        if (!user) {
            return '?';
        }
        return ((user.prenom || '').charAt(0) + (user.nom || '').charAt(0)).toUpperCase() || '?';
    }

    function getUser(id) {
        return state.users.find(function (user) {
            return user.id === Number(id);
        }) || null;
    }

    function getEquipement(id) {
        return state.equipements.find(function (equipement) {
            return equipement.id === Number(id);
        }) || null;
    }

    function getIntervention(id) {
        return state.interventions.find(function (intervention) {
            return intervention.id === Number(id);
        }) || null;
    }

    function getArticle(id) {
        return state.articles.find(function (article) {
            return article.id === Number(id);
        }) || null;
    }

    function getAction(id) {
        return state.actions.find(function (action) {
            return action.id === Number(id);
        }) || null;
    }

    function currentUser() {
        return state.currentUserId ? getUser(state.currentUserId) : null;
    }

    function nextId(items) {
        return items.reduce(function (max, item) {
            return Math.max(max, Number(item.id) || 0);
        }, 0) + 1;
    }

    function isAdmin(user) {
        return Boolean(user && user.role === 'Administrateur');
    }

    function isTechnician(user) {
        return Boolean(user && user.role === 'Technicien');
    }

    function canViewIntervention(user, intervention) {
        if (!user || !intervention) {
            return false;
        }
        return isAdmin(user) || intervention.id_demandeur === user.id || (isTechnician(user) && intervention.id_technicien === user.id);
    }

    function canManageIntervention(user, intervention) {
        if (!user || !intervention) {
            return false;
        }
        return isAdmin(user) || (isTechnician(user) && intervention.id_technicien === user.id);
    }

    function priorityTone(priority) {
        return { 'Faible': 'gray', 'Moyenne': 'blue', 'Haute': 'amber', 'Critique': 'red' }[priority] || 'gray';
    }

    function statusTone(status) {
        return { 'En attente': 'amber', 'En cours': 'blue', 'Terminée': 'green' }[status] || 'gray';
    }

    function equipmentStatusTone(status) {
        return { 'En service': 'green', 'En panne': 'red', 'En maintenance': 'amber', 'Réformé': 'gray' }[status] || 'gray';
    }

    function roleTone(role) {
        return { 'Administrateur': 'purple', 'Technicien': 'blue', 'Employé': 'green' }[role] || 'gray';
    }

    function categoryTone(category) {
        return CATEGORY_TONE[category] || 'gray';
    }

    function equipmentIcon(category) {
        return CATEGORY_ICON[category] || 'box';
    }

    function kbTone(category) {
        return KB_TONE[category] || 'gray';
    }

    function badgePriority(priority) {
        return '<span class="badge badge--' + priorityTone(priority) + '">' + esc(priority) + '</span>';
    }

    function badgeStatus(status) {
        return '<span class="badge badge--' + statusTone(status) + '">' + esc(status) + '</span>';
    }

    function badgeEquipmentStatus(status) {
        return '<span class="badge badge--' + equipmentStatusTone(status) + '">' + esc(status) + '</span>';
    }

    function badgeRole(role) {
        return '<span class="badge badge--' + roleTone(role) + '">' + esc(role) + '</span>';
    }

    function avatarHtml(user, sizeClass = '') {
        if (!user) {
            return '<span class="avatar ' + sizeClass + '" aria-hidden="true">?</span>';
        }
        const tone = (Number(user.id) % 5) + 1;
        return '<span class="avatar avatar--tone-' + tone + (sizeClass ? ' ' + sizeClass : '') + '" aria-hidden="true">' + esc(initials(user)) + '</span>';
    }

    function iconTile(iconName, tone, size = '') {
        const sizeClass = size === 'sm' ? ' icon-tile--sm' : size === 'lg' ? ' icon-tile--lg' : '';
        const px = size === 'lg' ? 24 : size === 'sm' ? 17 : 20;
        return '<span class="icon-tile' + sizeClass + ' tone-' + tone + '">' + icon(iconName, px) + '</span>';
    }

    function parseDate(value) {
        if (!value) {
            return null;
        }
        const date = value instanceof Date ? value : new Date(value);
        return Number.isNaN(date.getTime()) ? null : date;
    }

    function formatDate(value) {
        const date = parseDate(value);
        return date ? date.toLocaleDateString('fr-FR') : '—';
    }

    function formatDateTime(value) {
        const date = parseDate(value);
        if (!date) {
            return '—';
        }
        return date.toLocaleDateString('fr-FR') + ' à ' + date.toLocaleTimeString('fr-FR', { hour: '2-digit', minute: '2-digit' });
    }

    function formatDateOnly(value) {
        if (!value) {
            return '—';
        }
        const match = /^(\d{4})-(\d{2})-(\d{2})$/.exec(String(value));
        return match ? match[3] + '/' + match[2] + '/' + match[1] : formatDate(value);
    }

    function formatMonth(key) {
        const match = /^(\d{4})-(\d{2})$/.exec(String(key));
        if (!match) {
            return String(key || '—');
        }
        const month = Number(match[2]) - 1;
        return (MONTHS_SHORT[month] || match[2]) + ' ' + match[1].slice(2);
    }

    function statusCounts(interventions) {
        return {
            total: interventions.length,
            waiting: interventions.filter(function (item) { return item.statut === 'En attente'; }).length,
            progress: interventions.filter(function (item) { return item.statut === 'En cours'; }).length,
            done: interventions.filter(function (item) { return item.statut === 'Terminée'; }).length
        };
    }

    function averageResolutionHours() {
        const durations = state.interventions
            .filter(function (item) { return item.date_creation && item.date_resolution; })
            .map(function (item) {
                return (new Date(item.date_resolution).getTime() - new Date(item.date_creation).getTime()) / 3600000;
            })
            .filter(function (hours) { return Number.isFinite(hours) && hours >= 0; });
        if (!durations.length) {
            return null;
        }
        const average = durations.reduce(function (sum, hours) { return sum + hours; }, 0) / durations.length;
        return Math.round(average * 10) / 10;
    }

    function sortByDateDesc(a, b) {
        return new Date(b.date_creation).getTime() - new Date(a.date_creation).getTime();
    }

    function sortByDateAsc(a, b) {
        return new Date(a.date_creation).getTime() - new Date(b.date_creation).getTime();
    }

    function priorityRank(priority) {
        return { 'Critique': 1, 'Haute': 2, 'Moyenne': 3, 'Faible': 4 }[priority] || 5;
    }

    function normalizeText(value) {
        return String(value == null ? '' : value).trim().toLowerCase();
    }

    function pageHeading(eyebrow, title, description, actions = '') {
        return '<div class="page-heading"><div class="page-heading-copy">' +
            (eyebrow ? '<p class="eyebrow">' + esc(eyebrow) + '</p>' : '') +
            '<h2>' + esc(title) + '</h2>' +
            (description ? '<p>' + esc(description) + '</p>' : '') +
            '</div>' +
            (actions ? '<div class="page-actions">' + actions + '</div>' : '') +
            '</div>';
    }

    function kpiCard(iconName, tone, value, label, hint = '', context = '') {
        return '<div class="kpi-card"><div class="kpi-top"><span class="kpi-icon tone-' + tone + '">' + icon(iconName, 20) + '</span>' +
            (context ? '<span class="kpi-context">' + esc(context) + '</span>' : '') +
            '</div><div><div class="kpi-value">' + esc(value) + '</div><div class="kpi-label">' + esc(label) + '</div></div>' +
            (hint ? '<p class="kpi-hint">' + esc(hint) + '</p>' : '') +
            '</div>';
    }

    function summaryCard(iconName, tone, value, label) {
        return '<div class="summary-card"><span class="summary-icon tone-' + tone + '">' + icon(iconName, 19) + '</span><div><span class="summary-value">' + esc(value) + '</span><span class="summary-label">' + esc(label) + '</span></div></div>';
    }

    function summaryGrid(cards) {
        return '<div class="summary-grid">' + cards.join('') + '</div>';
    }

    function toastIcon(type) {
        return { success: 'check-circle', danger: 'alert-circle', warning: 'alert-triangle', info: 'info' }[type] || 'info';
    }

    let modalLastFocus = null;

    function showToast(message, type = 'success') {
        const root = document.getElementById('toast-root');
        if (!root) {
            return;
        }
        const toast = document.createElement('div');
        toast.className = 'toast toast--' + type;
        toast.setAttribute('role', type === 'danger' || type === 'warning' ? 'alert' : 'status');
        toast.innerHTML = '<span class="toast-icon">' + icon(toastIcon(type), 18) + '</span>' +
            '<div class="toast-body">' + esc(message) + '</div>' +
            '<button type="button" class="toast-close" aria-label="Fermer la notification">' + icon('x', 15) + '</button>';
        root.appendChild(toast);
        let removed = false;
        const remove = function () {
            if (removed) {
                return;
            }
            removed = true;
            clearTimeout(timer);
            toast.classList.add('is-leaving');
            setTimeout(function () {
                toast.remove();
            }, 190);
        };
        const timer = setTimeout(remove, 4500);
        const closeButton = toast.querySelector('.toast-close');
        if (closeButton) {
            closeButton.addEventListener('click', remove);
        }
    }

    function modalHeader(title, subtitle = '') {
        return '<div class="modal-header"><div><h2 class="modal-title" id="modal-title">' + esc(title) + '</h2>' +
            (subtitle ? '<p class="modal-subtitle">' + esc(subtitle) + '</p>' : '') +
            '</div><button type="button" class="icon-btn modal-close" data-action="close-modal" aria-label="Fermer la fenêtre">' + icon('x', 18) + '</button></div>';
    }

    function modalFocusable() {
        const root = document.getElementById('modal-root');
        if (!root) {
            return [];
        }
        return Array.from(root.querySelectorAll('a[href], button:not([disabled]), input:not([disabled]):not([type="hidden"]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])')).filter(function (element) {
            return element.offsetParent !== null;
        });
    }

    function showModal(options) {
        const root = document.getElementById('modal-root');
        if (!root) {
            return;
        }
        const alreadyOpen = root.innerHTML !== '';
        if (!alreadyOpen) {
            modalLastFocus = document.activeElement;
        }
        pendingConfirm = null;
        const size = options.size || 'md';
        root.innerHTML = '<div class="modal-backdrop" data-modal-backdrop>' +
            '<div class="modal modal--' + size + '" role="dialog" aria-modal="true" aria-labelledby="modal-title" tabindex="-1">' +
            (options.header || '') + (options.body || '') + (options.footer || '') +
            '</div></div>';
        document.body.classList.add('no-scroll');
        const modal = root.querySelector('.modal');
        let focusTarget = null;
        if (options.focusSelector) {
            focusTarget = root.querySelector(options.focusSelector);
        }
        if (!focusTarget) {
            const focusables = modalFocusable();
            focusTarget = focusables[0] || modal;
        }
        if (focusTarget) {
            focusTarget.focus();
        }
    }

    function closeModal() {
        const root = document.getElementById('modal-root');
        if (!root || !root.innerHTML) {
            return;
        }
        root.innerHTML = '';
        document.body.classList.remove('no-scroll');
        pendingConfirm = null;
        const lastFocus = modalLastFocus;
        modalLastFocus = null;
        if (lastFocus && document.contains(lastFocus) && typeof lastFocus.focus === 'function') {
            lastFocus.focus({ preventScroll: true });
        }
    }

    function openConfirm(options) {
        const tone = options.tone || 'danger';
        const warning = options.warning || '';
        showModal({
            size: 'sm',
            header: modalHeader(options.title, options.subtitle || ''),
            body: '<div class="modal-body"><div class="confirm-body">' +
                '<span class="confirm-icon tone-' + (tone === 'danger' ? 'red' : tone === 'warning' ? 'amber' : 'blue') + '">' +
                icon(tone === 'danger' ? 'alert-triangle' : 'info', 21) + '</span>' +
                '<div class="confirm-text">' + (options.body || '') +
                (warning ? '<div class="alert alert--warning confirm-warning">' + icon('info', 17) + '<div>' + warning + '</div></div>' : '') +
                '</div></div></div>',
            footer: '<div class="modal-footer"><button type="button" class="btn btn-secondary" data-action="close-modal">Annuler</button>' +
                '<button type="button" class="btn btn-' + (tone === 'danger' ? 'danger' : 'primary') + '" data-action="confirm-modal-ok">' + esc(options.confirmLabel || 'Confirmer') + '</button></div>',
            focusSelector: '.modal-footer [data-action="close-modal"]'
        });
        pendingConfirm = { onConfirm: options.onConfirm };
    }

    function runConfirm() {
        const action = pendingConfirm;
        pendingConfirm = null;
        closeModal();
        if (action && typeof action.onConfirm === 'function') {
            action.onConfirm();
        }
    }

    function emptyState(iconName, title, text, actions = '') {
        return '<div class="empty-state"><span class="empty-icon">' + icon(iconName, 24) + '</span>' +
            '<h3 class="empty-title">' + esc(title) + '</h3>' +
            '<p class="empty-text">' + esc(text) + '</p>' +
            (actions ? '<div class="empty-actions">' + actions + '</div>' : '') +
            '</div>';
    }

    function tableEmpty(colspan, text) {
        return '<tr><td colspan="' + colspan + '" class="table-empty"><div class="empty-inline">' + icon('inbox', 26) + '<span>' + esc(text) + '</span></div></td></tr>';
    }

    function homeFor(user) {
        if (isAdmin(user)) {
            return '#/admin/dashboard';
        }
        if (isTechnician(user)) {
            return '#/technicien/dashboard';
        }
        return '#/employe/dashboard';
    }

    function profileCard(user) {
        if (!user) {
            return '';
        }
        return '<button type="button" class="profile-card" data-action="quick-login" data-id="' + user.id + '">' +
            '<span class="profile-card-top">' + avatarHtml(user, 'avatar--sm') + '<span class="profile-card-arrow">' + icon('arrow-right', 15) + '</span></span>' +
            '<span class="profile-card-info"><span class="profile-card-name">' + esc(fullName(user)) + '</span>' +
            '<span class="profile-card-role">' + esc(user.role) + (user.departement ? ' · ' + esc(user.departement) : '') + '</span></span>' +
            '</button>';
    }

    function previewRow(label, detail, percent, variant = '') {
        return '<div class="preview-row"><span>' + esc(label) + '</span><span>' + esc(detail) + '</span>' +
            '<div class="preview-track"><div class="preview-bar' + (variant ? ' preview-bar--' + variant : '') + '" style="width: ' + percent + '%"></div></div></div>';
    }

    function renderLogin() {
        const interventions = state.interventions;
        const counts = statusCounts(interventions);
        const eq = state.equipements;
        const service = eq.filter(function (item) { return item.statut === 'En service'; }).length;
        const servicePct = eq.length ? Math.round(service / eq.length * 100) : 0;
        const progressPct = counts.total ? Math.round((counts.progress + counts.waiting) / counts.total * 100) : 0;
        const donePct = counts.total ? Math.round(counts.done / counts.total * 100) : 0;
        const features = [
            { iconName: 'ticket', title: 'Demandes centralisées', text: 'Un guichet unique pour signaler chaque incident informatique.' },
            { iconName: 'users', title: 'Suivi par rôle', text: 'Employés, techniciens et administrateurs disposent de leur espace dédié.' },
            { iconName: 'book', title: 'Base de connaissances', text: 'Des solutions et procédures consultables à tout moment.' }
        ].map(function (feature) {
            return '<li class="showcase-feature"><span class="showcase-feature-icon">' + icon(feature.iconName, 14) + '</span>' +
                '<div><strong>' + esc(feature.title) + '</strong><span>' + esc(feature.text) + '</span></div></li>';
        }).join('');
        const profiles = [getUser(1), getUser(2), getUser(4)].map(profileCard).join('');
        return '<div class="login-page">' +
            '<section class="login-showcase" aria-labelledby="showcase-title">' +
            '<div class="showcase-brand"><span class="showcase-logo"><img src="assets/images/cofat-logo-light.png" alt="COFAT"></span></div>' +
            '<div class="showcase-copy">' +
            '<span class="showcase-eyebrow">Portail de support informatique</span>' +
            '<h1 id="showcase-title">Un support IT plus <span>simple, rapide et transparent.</span></h1>' +
            '<p>Signalez un incident, suivez son traitement et consultez les solutions de l\'équipe informatique depuis une interface unique.</p>' +
            '<ul class="showcase-features">' + features + '</ul>' +
            '</div>' +
            '<div class="showcase-preview" aria-hidden="true">' +
            '<div class="preview-head"><span class="preview-head-left"><span class="preview-dot"></span>Aperçu de la démonstration</span>' +
            '<span class="preview-total">' + interventions.length + ' demandes</span></div>' +
            previewRow('Équipements en service', service + ' / ' + eq.length, servicePct, 'green') +
            previewRow('Demandes à traiter ou en cours', counts.waiting + counts.progress + ' / ' + counts.total, progressPct, 'amber') +
            previewRow('Demandes clôturées', counts.done + ' / ' + counts.total, donePct) +
            '</div>' +
            '<div class="showcase-bottom"><span><strong>Démonstration statique</strong> — données fictives</span><span>COFAT · Support IT</span></div>' +
            '</section>' +
            '<main class="login-panel" id="main-content" tabindex="-1">' +
            '<div class="login-card">' +
            '<div class="login-mobile-brand"><img src="assets/images/cofat-logo.png" alt="COFAT"></div>' +
            '<div class="login-header"><p class="eyebrow">Connexion</p><h2>Accéder au portail</h2>' +
            '<p>Choisissez un profil de démonstration ou saisissez une adresse email pour explorer l\'application.</p></div>' +
            '<div class="demo-banner">' + icon('info', 17) + '<div><strong>Démonstration statique.</strong> Aucune donnée réelle n\'est utilisée. La connexion ne vérifie pas le mot de passe et les modifications restent dans votre navigateur.</div></div>' +
            '<div class="profile-grid">' + profiles + '</div>' +
            '<div class="form-divider">ou connexion par email</div>' +
            '<form data-form="login" novalidate>' +
            '<div data-form-errors></div>' +
            '<div class="form-grid">' +
            '<div class="form-group form-group--full"><label class="form-label" for="login-email">Adresse email de démonstration</label>' +
            '<div class="input-icon">' + icon('mail', 16) + '<input type="email" id="login-email" name="email" class="input" autocomplete="username" placeholder="admin@demo.local" required></div></div>' +
            '<div class="form-group form-group--full"><label class="form-label" for="login-password">Mot de passe (non vérifié)</label>' +
            '<div class="password-wrap"><input type="password" id="login-password" name="password" class="input" autocomplete="current-password" placeholder="Saisissez ou laissez vide">' +
            '<button type="button" class="password-toggle" data-action="toggle-password" aria-label="Afficher le mot de passe">' + icon('eye', 18) + '</button></div></div>' +
            '</div>' +
            '<button type="submit" class="btn btn-primary btn-block mt-16">Se connecter' + icon('arrow-right', 16) + '</button>' +
            '</form>' +
            '<p class="login-footnote">Comptes de démonstration : admin@demo.local, tech@demo.local, tech2@demo.local, employe@demo.local…<br>Le mot de passe n\'est pas contrôlé.</p>' +
            '</div></main></div>';
    }

    function renderNav(user, activePath) {
        const ownOrders = state.interventions.filter(function (item) { return item.id_demandeur === user.id; }).length;
        const nonDone = state.interventions.filter(function (item) { return item.statut !== 'Terminée'; }).length;
        const assignedActive = state.interventions.filter(function (item) {
            return item.id_technicien === user.id && item.statut !== 'Terminée';
        }).length;
        let groups = [];
        if (isAdmin(user)) {
            groups = [
                {
                    label: 'Pilotage',
                    items: [
                        { href: '#/admin/dashboard', path: '/admin/dashboard', label: 'Tableau de bord', iconName: 'dashboard' },
                        { href: '#/admin/supervision', path: '/admin/supervision', label: 'Supervision', iconName: 'clipboard-check', count: nonDone }
                    ]
                },
                {
                    label: 'Gestion',
                    items: [
                        { href: '#/admin/utilisateurs', path: '/admin/utilisateurs', label: 'Utilisateurs', iconName: 'users', count: state.users.length },
                        { href: '#/admin/equipements', path: '/admin/equipements', label: 'Équipements', iconName: 'monitor', count: state.equipements.length },
                        { href: '#/base-connaissances', path: '/base-connaissances', label: 'Base de connaissances', iconName: 'book', count: state.articles.length }
                    ]
                },
                {
                    label: 'Support',
                    items: [
                        { href: '#/mes-demandes', path: '/mes-demandes', label: 'Mes demandes', iconName: 'ticket', count: ownOrders }
                    ]
                }
            ];
        } else if (isTechnician(user)) {
            groups = [
                {
                    label: 'Espace technicien',
                    items: [
                        { href: '#/technicien/dashboard', path: '/technicien/dashboard', label: 'Tableau de bord', iconName: 'dashboard' },
                        { href: '#/technicien/interventions', path: '/technicien/interventions', label: 'Mes interventions', iconName: 'wrench', count: assignedActive }
                    ]
                },
                {
                    label: 'Support',
                    items: [
                        { href: '#/base-connaissances', path: '/base-connaissances', label: 'Base de connaissances', iconName: 'book', count: state.articles.length },
                        { href: '#/equipements', path: '/equipements', label: 'Parc informatique', iconName: 'monitor', count: state.equipements.length },
                        { href: '#/mes-demandes', path: '/mes-demandes', label: 'Mes demandes', iconName: 'ticket', count: ownOrders }
                    ]
                }
            ];
        } else {
            groups = [
                {
                    label: 'Espace employé',
                    items: [
                        { href: '#/employe/dashboard', path: '/employe/dashboard', label: 'Tableau de bord', iconName: 'dashboard' },
                        { href: '#/mes-demandes', path: '/mes-demandes', label: 'Mes demandes', iconName: 'ticket', count: ownOrders }
                    ]
                },
                {
                    label: 'Ressources',
                    items: [
                        { href: '#/base-connaissances', path: '/base-connaissances', label: 'Base de connaissances', iconName: 'book', count: state.articles.length },
                        { href: '#/equipements', path: '/equipements', label: 'Parc informatique', iconName: 'monitor', count: state.equipements.length }
                    ]
                }
            ];
        }
        return '<nav class="sidebar-nav" aria-label="Navigation principale">' + groups.map(function (group) {
            return '<div class="nav-group"><div class="nav-group-label">' + esc(group.label) + '</div>' + group.items.map(function (item) {
                const active = activePath === item.path;
                return '<a class="nav-link' + (active ? ' is-active' : '') + '" href="' + item.href + '"' + (active ? ' aria-current="page"' : '') + '>' +
                    icon(item.iconName, 18) +
                    '<span class="nav-label">' + esc(item.label) + '</span>' +
                    (item.count != null ? '<span class="nav-count">' + item.count + '</span>' : '') +
                    '</a>';
            }).join('') + '</div>';
        }).join('') + '</nav>';
    }

    function renderShell(user, activePath, content, meta) {
        const ctaActive = activePath === '/nouvelle-demande';
        const profileOptions = state.users.map(function (item) {
            return '<option value="' + item.id + '"' + (item.id === user.id ? ' selected' : '') + '>' + esc(fullName(item)) + ' — ' + esc(item.role) + '</option>';
        }).join('');
        return '<div class="app-shell">' +
            '<aside class="sidebar" id="sidebar" aria-label="Barre latérale">' +
            '<div class="sidebar-top"><div class="sidebar-brand-row">' +
            '<a class="sidebar-brand" href="' + homeFor(user) + '" aria-label="Portail COFAT — Accueil">' +
            '<span class="brand-logo"><img src="assets/images/cofat-logo-light.png" alt="COFAT"></span>' +
            '<span class="brand-text"><strong>Support IT</strong><small>Portail COFAT</small></span></a>' +
            '<button type="button" class="sidebar-close" data-action="close-sidebar" aria-label="Fermer le menu">' + icon('x', 18) + '</button>' +
            '</div></div>' +
            '<a class="sidebar-cta' + (ctaActive ? ' is-active' : '') + '" href="#/nouvelle-demande"' + (ctaActive ? ' aria-current="page"' : '') + '>' + icon('plus', 17) + ' Nouvelle demande</a>' +
            renderNav(user, activePath) +
            '<div class="sidebar-help"><div class="sidebar-help-title">' + icon('sparkles', 14) + ' Mode démonstration</div>' +
            '<p class="sidebar-help-text">Les données sont fictives et enregistrées uniquement dans votre navigateur.</p>' +
            '<button type="button" class="sidebar-reset-btn" data-action="reset-demo">' + icon('refresh', 14) + ' Réinitialiser les données</button></div>' +
            '<div class="sidebar-user">' + avatarHtml(user, 'avatar--sm') +
            '<div class="sidebar-user-info"><span class="sidebar-user-name">' + esc(fullName(user)) + '</span>' +
            '<span class="sidebar-user-role">' + esc(user.role) + (user.departement ? ' · ' + esc(user.departement) : '') + '</span></div>' +
            '<button type="button" class="sidebar-logout" data-action="logout" title="Se déconnecter" aria-label="Se déconnecter">' + icon('logout', 17) + '</button></div>' +
            '</aside>' +
            '<div class="sidebar-backdrop" data-action="close-sidebar"></div>' +
            '<div class="main-shell">' +
            '<header class="topbar">' +
            '<button type="button" class="icon-btn mobile-menu-btn" data-action="open-sidebar" aria-label="Ouvrir le menu" aria-controls="sidebar" aria-expanded="false">' + icon('menu', 20) + '</button>' +
            '<div class="topbar-title"><h1>' + esc(meta.title) + '</h1><p>' + esc(meta.subtitle || '') + '</p></div>' +
            '<div class="topbar-actions">' +
            '<span class="demo-pill">Démo statique</span>' +
            '<label class="profile-switch"><span class="profile-switch-label">Profil</span>' +
            '<select id="profile-switch" aria-label="Changer de profil de démonstration">' + profileOptions + '</select></label>' +
            '<button type="button" class="icon-btn topbar-icon-btn" data-action="reset-demo" title="Réinitialiser la démo" aria-label="Réinitialiser la démo">' + icon('refresh', 18) + '</button>' +
            '<button type="button" class="icon-btn topbar-icon-btn" data-action="logout" title="Se déconnecter" aria-label="Se déconnecter">' + icon('logout', 18) + '</button>' +
            '</div></header>' +
            '<main class="page-content page-anim" id="main-content" tabindex="-1">' + content + '</main>' +
            '<footer class="app-footer">Démonstration statique — données fictives stockées localement dans votre navigateur. Aucune connexion à un serveur ni donnée réelle.</footer>' +
            '</div></div>';
    }

    function openSidebar() {
        const sidebar = document.getElementById('sidebar');
        const backdrop = document.querySelector('.sidebar-backdrop');
        const button = document.querySelector('.mobile-menu-btn');
        if (sidebar) {
            sidebar.classList.add('is-open');
        }
        if (backdrop) {
            backdrop.classList.add('is-visible');
        }
        if (button) {
            button.setAttribute('aria-expanded', 'true');
        }
    }

    function closeSidebar() {
        const sidebar = document.getElementById('sidebar');
        const backdrop = document.querySelector('.sidebar-backdrop');
        const button = document.querySelector('.mobile-menu-btn');
        if (sidebar) {
            sidebar.classList.remove('is-open');
        }
        if (backdrop) {
            backdrop.classList.remove('is-visible');
        }
        if (button) {
            button.setAttribute('aria-expanded', 'false');
        }
    }

    function destroyCharts() {
        activeCharts.forEach(function (chart) {
            try {
                chart.destroy();
            } catch (error) {
                return;
            }
        });
        activeCharts = [];
    }

    function registerChart(canvasId, config) {
        const canvas = document.getElementById(canvasId);
        if (!canvas || typeof window.Chart === 'undefined') {
            return null;
        }
        if (window.Chart.defaults) {
            window.Chart.defaults.font.family = getComputedStyle(document.body).fontFamily;
            window.Chart.defaults.font.size = 11;
            window.Chart.defaults.color = '#64748b';
        }
        try {
            const chart = new window.Chart(canvas, config);
            activeCharts.push(chart);
            return chart;
        } catch (error) {
            return null;
        }
    }

    function renderActivityList(items, options = {}) {
        if (!items.length) {
            return '<div class="card-body">' + emptyState('inbox', 'Aucune activité', 'Aucune intervention ne correspond pour le moment.') + '</div>';
        }
        const showAssignee = options.showAssignee !== false;
        return '<div class="activity-list">' + items.map(function (item) {
            const demandeur = getUser(item.id_demandeur);
            const technicien = getUser(item.id_technicien);
            const equipement = getEquipement(item.id_equipement);
            let side = '';
            if (showAssignee) {
                side = technicien
                    ? '<span class="assignee">' + avatarHtml(technicien, 'avatar--xs') + esc(fullName(technicien)) + '</span>'
                    : '<span class="unassigned">Non affecté</span>';
            }
            return '<a class="activity-item" href="#/interventions/' + item.id + '">' +
                '<span class="activity-icon">' + icon('ticket', 18) + '</span>' +
                '<span class="activity-main">' +
                '<span class="activity-title">' + esc(item.titre) + '</span>' +
                '<span class="activity-meta">#' + item.id + ' · ' + esc(fullName(demandeur)) + (equipement ? ' · ' + esc(equipement.nom) : '') + ' · ' + esc(formatDate(item.date_creation)) + '</span>' +
                '<span class="activity-badges">' + badgePriority(item.priorite) + badgeStatus(item.statut) + '</span>' +
                '</span>' +
                '<span class="activity-side">' + side + icon('chevron-right', 16) + '</span>' +
                '</a>';
        }).join('') + '</div>';
    }

    function resourceItem(iconName, tone, value, label, side) {
        return '<div class="resource-item"><span class="resource-icon tone-' + tone + '">' + icon(iconName, 18) + '</span>' +
            '<div class="resource-copy"><span class="resource-value">' + esc(value) + '</span><span class="resource-label">' + esc(label) + '</span></div>' +
            '<span class="resource-side">' + esc(side) + '</span></div>';
    }

    function renderParkResources() {
        const total = state.equipements.length;
        const definitions = [
            { statut: 'En service', tone: 'green', iconName: 'monitor' },
            { statut: 'En panne', tone: 'red', iconName: 'alert-triangle' },
            { statut: 'En maintenance', tone: 'amber', iconName: 'wrench' },
            { statut: 'Réformé', tone: 'gray', iconName: 'archive' }
        ];
        return '<div class="resource-list">' + definitions.map(function (definition) {
            const count = state.equipements.filter(function (item) { return item.statut === definition.statut; }).length;
            const pct = total ? Math.round(count / total * 100) : 0;
            return resourceItem(definition.iconName, definition.tone, count, definition.statut, pct + ' %');
        }).join('') + '</div>';
    }

    function renderAdminDashboard() {
        const interventions = state.interventions;
        const counts = statusCounts(interventions);
        const avg = averageResolutionHours();
        const donePct = counts.total ? Math.round(counts.done / counts.total * 100) : 0;
        const employees = state.users.filter(function (item) { return item.role === 'Employé'; }).length;
        const techs = state.users.filter(function (item) { return item.role === 'Technicien'; }).length;
        const recent = interventions.slice().sort(sortByDateDesc).slice(0, 5);
        const heading = pageHeading('Pilotage', 'Tableau de bord', 'Vue d’ensemble des interventions, de la charge des techniciens et de l’état du parc informatique.', '<a class="btn btn-primary" href="#/admin/supervision">' + icon('clipboard-check', 17) + ' Superviser les interventions</a>');
        const kpis = '<div class="kpi-grid">' +
            kpiCard('ticket', 'blue', counts.total, 'Total interventions', 'Toutes demandes confondues', 'Toutes') +
            kpiCard('clock', 'amber', counts.waiting, 'En attente', 'À qualifier et affecter', 'À traiter') +
            kpiCard('activity', 'blue', counts.progress, 'En cours', 'Interventions en traitement', 'En cours') +
            kpiCard('check-circle', 'green', counts.done, 'Terminées', donePct + ' % des demandes clôturées', 'Clôturées') +
            '</div>';
        const summary = summaryGrid([
            summaryCard('clock', 'amber', avg === null ? '—' : avg + ' h', 'Temps moyen de résolution'),
            summaryCard('users', 'purple', employees, 'Employés'),
            summaryCard('wrench', 'blue', techs, 'Techniciens'),
            summaryCard('monitor', 'green', state.equipements.length, 'Équipements')
        ]);
        const deptCard = '<div class="card"><div class="card-header"><div class="card-header-left"><span class="card-header-icon">' + icon('bar-chart', 17) + '</span>' +
            '<div><h3 class="card-title">Interventions par département</h3><p class="card-subtitle">Département du demandeur, du plus actif au moins actif</p></div></div></div>' +
            '<div class="card-body"><div class="chart-wrap"><canvas id="chartDepartements" role="img" aria-label="Graphique des interventions par département"></canvas></div></div></div>';
        const statutCard = '<div class="card"><div class="card-header"><div class="card-header-left"><span class="card-header-icon">' + icon('pie-chart', 17) + '</span>' +
            '<div><h3 class="card-title">Répartition par statut</h3><p class="card-subtitle">Avancement global du traitement</p></div></div></div>' +
            '<div class="card-body"><div class="chart-wrap"><canvas id="chartStatuts" role="img" aria-label="Graphique de répartition des interventions par statut"></canvas>' +
            '<div class="chart-center"><strong>' + counts.total + '</strong><span>Total</span></div></div></div></div>';
        const techCard = '<div class="card"><div class="card-header"><div class="card-header-left"><span class="card-header-icon">' + icon('wrench', 17) + '</span>' +
            '<div><h3 class="card-title">Charge des techniciens</h3><p class="card-subtitle">Interventions non terminées par technicien</p></div></div></div>' +
            '<div class="card-body"><div class="chart-wrap"><canvas id="chartTechniciens" role="img" aria-label="Graphique de la charge des techniciens"></canvas></div></div></div>';
        const evolutionCard = '<div class="card"><div class="card-header"><div class="card-header-left"><span class="card-header-icon">' + icon('trending', 17) + '</span>' +
            '<div><h3 class="card-title">Évolution mensuelle</h3><p class="card-subtitle">Demandes créées par mois</p></div></div></div>' +
            '<div class="card-body"><div class="chart-wrap chart-wrap--sm"><canvas id="chartEvolution" role="img" aria-label="Graphique de l’évolution mensuelle des interventions"></canvas></div></div></div>';
        const chartsRow1 = '<div class="grid grid-12 mb-16">' +
            '<div class="span-8">' + deptCard + '</div>' +
            '<div class="span-4">' + statutCard + '</div>' +
            '</div>';
        const chartsRow2 = '<div class="grid grid-12 mb-16">' +
            '<div class="span-6">' + techCard + '</div>' +
            '<div class="span-6">' + evolutionCard + '</div>' +
            '</div>';
        const recentCard = '<div class="card"><div class="card-header"><div class="card-header-left"><span class="card-header-icon">' + icon('activity', 17) + '</span>' +
            '<div><h3 class="card-title">Demandes récentes</h3><p class="card-subtitle">Les 5 dernières interventions enregistrées</p></div></div>' +
            '<div class="card-header-action"><a class="link-arrow" href="#/admin/supervision">Tout voir' + icon('arrow-right', 15) + '</a></div></div>' +
            '<div class="card-body card-body--flush">' + renderActivityList(recent) + '</div></div>';
        const parkCard = '<div class="card"><div class="card-header"><div class="card-header-left"><span class="card-header-icon">' + icon('monitor', 17) + '</span>' +
            '<div><h3 class="card-title">État du parc</h3><p class="card-subtitle">' + state.equipements.length + ' équipements inventoriés</p></div></div>' +
            '<div class="card-header-action"><a class="link-arrow" href="#/admin/equipements">Gérer' + icon('arrow-right', 15) + '</a></div></div>' +
            '<div class="card-body">' + renderParkResources() + '</div></div>';
        return heading + kpis + summary + chartsRow1 + chartsRow2 +
            '<div class="grid grid-12"><div class="span-8">' + recentCard + '</div><div class="span-4">' + parkCard + '</div></div>';
    }

    function mountAdminDashboardCharts() {
        const interventions = state.interventions;
        const deptMap = {};
        interventions.forEach(function (item) {
            const demandeur = getUser(item.id_demandeur);
            const key = demandeur && demandeur.departement ? demandeur.departement : 'Non renseigné';
            deptMap[key] = (deptMap[key] || 0) + 1;
        });
        const deptEntries = Object.keys(deptMap).map(function (key) { return [key, deptMap[key]]; }).sort(function (a, b) { return b[1] - a[1]; });
        const statutValues = STATUTS.map(function (status) {
            return interventions.filter(function (item) { return item.statut === status; }).length;
        });
        const techMap = {};
        interventions.filter(function (item) { return item.statut !== 'Terminée'; }).forEach(function (item) {
            const technicien = getUser(item.id_technicien);
            const key = technicien ? fullName(technicien) : 'Non affecté';
            techMap[key] = (techMap[key] || 0) + 1;
        });
        const techEntries = Object.keys(techMap).map(function (key) { return [key, techMap[key]]; }).sort(function (a, b) { return b[1] - a[1]; });
        const evolutionMap = {};
        interventions.forEach(function (item) {
            const date = parseDate(item.date_creation);
            if (!date) {
                return;
            }
            const key = date.getFullYear() + '-' + String(date.getMonth() + 1).padStart(2, '0');
            evolutionMap[key] = (evolutionMap[key] || 0) + 1;
        });
        const evolutionKeys = Object.keys(evolutionMap).sort();

        registerChart('chartDepartements', {
            type: 'bar',
            data: {
                labels: deptEntries.map(function (entry) { return entry[0]; }),
                datasets: [{
                    label: 'Interventions',
                    data: deptEntries.map(function (entry) { return entry[1]; }),
                    backgroundColor: '#0b63ce',
                    hoverBackgroundColor: '#00479f',
                    borderRadius: 7,
                    borderSkipped: false,
                    maxBarThickness: 42
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    x: { grid: { display: false }, ticks: { color: '#64748b' } },
                    y: { beginAtZero: true, ticks: { precision: 0, stepSize: 1, color: '#64748b' }, grid: { color: '#eef2f7' }, border: { display: false } }
                }
            }
        });

        registerChart('chartStatuts', {
            type: 'doughnut',
            data: {
                labels: STATUTS,
                datasets: [{
                    data: statutValues,
                    backgroundColor: ['#e69b00', '#0d6efd', '#0e9f6e'],
                    borderColor: '#ffffff',
                    borderWidth: 3,
                    hoverOffset: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '70%',
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { usePointStyle: true, pointStyle: 'circle', boxWidth: 7, boxHeight: 7, padding: 14, color: '#475569' }
                    }
                }
            }
        });

        registerChart('chartTechniciens', {
            type: 'bar',
            data: {
                labels: techEntries.map(function (entry) { return entry[0]; }),
                datasets: [{
                    label: 'Interventions non terminées',
                    data: techEntries.map(function (entry) { return entry[1]; }),
                    backgroundColor: techEntries.map(function (entry) { return entry[0] === 'Non affecté' ? '#94a3b8' : '#6f42c1'; }),
                    borderRadius: 6,
                    borderSkipped: false,
                    maxBarThickness: 34
                }]
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    x: { beginAtZero: true, ticks: { precision: 0, stepSize: 1, color: '#64748b' }, grid: { color: '#eef2f7' }, border: { display: false } },
                    y: { grid: { display: false }, ticks: { color: '#475569' } }
                }
            }
        });

        registerChart('chartEvolution', {
            type: 'line',
            data: {
                labels: evolutionKeys.map(formatMonth),
                datasets: [{
                    label: 'Interventions',
                    data: evolutionKeys.map(function (key) { return evolutionMap[key]; }),
                    borderColor: '#00479f',
                    backgroundColor: 'rgba(11, 99, 206, 0.10)',
                    fill: true,
                    tension: 0.35,
                    pointRadius: 4,
                    pointBackgroundColor: '#00479f',
                    pointBorderColor: '#ffffff',
                    pointBorderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    x: { grid: { display: false }, ticks: { color: '#64748b' } },
                    y: { beginAtZero: true, ticks: { precision: 0, stepSize: 1, color: '#64748b' }, grid: { color: '#eef2f7' }, border: { display: false } }
                }
            }
        });
    }

    function optionsHtml(items, selected) {
        return items.map(function (item) {
            const value = Array.isArray(item) ? item[0] : item;
            const label = Array.isArray(item) ? item[1] : item;
            return '<option value="' + esc(value) + '"' + (String(value) === String(selected) ? ' selected' : '') + '>' + esc(label) + '</option>';
        }).join('');
    }

    function filterSearchField(scope, value, placeholder) {
        const id = 'filter-' + scope + '-q';
        return '<div class="filter-field filter-field--search"><label class="filter-label" for="' + id + '">Recherche</label>' +
            '<div class="input-icon">' + icon('search', 16) +
            '<input type="search" class="input input--sm" id="' + id + '" data-filter="q" data-scope="' + scope + '" value="' + esc(value) + '" placeholder="' + esc(placeholder) + '" autocomplete="off">' +
            '</div></div>';
    }

    function filterSelectField(scope, field, label, selected, items, placeholder = '') {
        const id = 'filter-' + scope + '-' + field;
        return '<div class="filter-field"><label class="filter-label" for="' + id + '">' + esc(label) + '</label>' +
            '<select class="select select--sm" id="' + id + '" data-filter="' + field + '" data-scope="' + scope + '">' +
            (placeholder !== null ? '<option value="">' + esc(placeholder) + '</option>' : '') +
            optionsHtml(items, selected) + '</select></div>';
    }

    function filterResetButton(scope) {
        const active = hasNonDefaultFilter(scope);
        return '<div class="filter-actions"><button type="button" class="btn btn-sm btn-secondary" data-action="clear-filters" data-scope="' + scope + '"' + (active ? '' : ' disabled') + '>' + icon('refresh', 15) + ' Réinitialiser</button></div>';
    }

    function hasNonDefaultFilter(scope) {
        const defaults = defaultFilters()[scope];
        const current = ui.filters[scope];
        if (!defaults || !current) {
            return false;
        }
        return Object.keys(defaults).some(function (key) {
            return current[key] !== defaults[key];
        });
    }

    function filterSummary(scope, filteredCount, totalCount, singular, plural) {
        return '<div class="filter-summary"><span><strong>' + filteredCount + '</strong> ' + (filteredCount > 1 ? plural : singular) + ' sur ' + totalCount + '</span>' +
            (hasNonDefaultFilter(scope) ? '<span>Filtres actifs</span>' : '') + '</div>';
    }

    function sortInterventions(list, sort) {
        const copy = list.slice();
        if (sort === 'date_asc') {
            copy.sort(sortByDateAsc);
        } else if (sort === 'priorite') {
            copy.sort(function (a, b) {
                return priorityRank(a.priorite) - priorityRank(b.priorite) || sortByDateDesc(a, b);
            });
        } else {
            copy.sort(sortByDateDesc);
        }
        return copy;
    }

    function matchesInterventionQuery(item, query) {
        if (!query) {
            return true;
        }
        const equipement = getEquipement(item.id_equipement);
        const demandeur = getUser(item.id_demandeur);
        const technicien = getUser(item.id_technicien);
        return [
            item.titre,
            item.description,
            '#' + item.id,
            equipement ? equipement.nom : '',
            equipement ? equipement.code_inventaire : '',
            fullName(demandeur),
            fullName(technicien)
        ].some(function (value) {
            return normalizeText(value).includes(query);
        });
    }

    function interventionEquipmentLabel(item) {
        const equipement = getEquipement(item.id_equipement);
        if (!equipement) {
            return 'Sans équipement';
        }
        return equipement.nom + ' (' + equipement.code_inventaire + ')';
    }

    function renderEmployeeDashboard(user) {
        const mine = state.interventions.filter(function (item) { return item.id_demandeur === user.id; });
        const counts = statusCounts(mine);
        const active = counts.waiting + counts.progress;
        const recent = mine.slice().sort(sortByDateDesc).slice(0, 5);
        const welcome = '<div class="welcome-card">' +
            '<div class="welcome-copy"><span class="welcome-eyebrow">' + icon('sparkles', 14) + ' Espace employé</span>' +
            '<h2 class="welcome-title">Bonjour ' + esc(user.prenom) + ', comment pouvons-nous vous aider ?</h2>' +
            '<p class="welcome-text">Signalez un incident informatique, suivez le traitement de vos demandes et trouvez rapidement une solution dans la base de connaissances.</p>' +
            '<div class="welcome-actions"><a class="btn btn-light" href="#/nouvelle-demande">' + icon('plus', 17) + ' Nouvelle demande</a>' +
            '<a class="btn btn-on-dark" href="#/mes-demandes">Voir mes demandes' + icon('arrow-right', 16) + '</a></div></div>' +
            '<div class="welcome-side"><span class="welcome-side-icon">' + icon('activity', 22) + '</span>' +
            '<div><span class="welcome-side-value">' + active + '</span><span class="welcome-side-label">demande' + (active > 1 ? 's' : '') + ' en attente ou en cours</span></div></div>' +
            '</div>';
        const kpis = '<div class="kpi-grid">' +
            kpiCard('ticket', 'blue', counts.total, 'Mes demandes', 'Toutes vos demandes confondues', 'Total') +
            kpiCard('clock', 'amber', counts.waiting, 'En attente', 'En file de traitement', 'À traiter') +
            kpiCard('activity', 'blue', counts.progress, 'En cours', 'En cours de traitement', 'En cours') +
            kpiCard('check-circle', 'green', counts.done, 'Terminées', 'Demandes clôturées', 'Clôturées') +
            '</div>';
        const recentBody = recent.length
            ? renderActivityList(recent)
            : emptyState('inbox', 'Aucune demande pour le moment', 'Vous n\'avez pas encore envoyé de demande d\'intervention.', '<a class="btn btn-primary btn-sm" href="#/nouvelle-demande">' + icon('plus', 15) + ' Créer une demande</a>');
        const recentCard = '<div class="card"><div class="card-header"><div class="card-header-left"><span class="card-header-icon">' + icon('ticket', 17) + '</span>' +
            '<div><h3 class="card-title">Mes dernières demandes</h3><p class="card-subtitle">Suivi des interventions que vous avez signalées</p></div></div>' +
            '<div class="card-header-action"><a class="link-arrow" href="#/mes-demandes">Tout voir' + icon('arrow-right', 15) + '</a></div></div>' +
            '<div class="' + (recent.length ? 'card-body card-body--flush' : 'card-body') + '">' + recentBody + '</div></div>';
        const helpCard = '<div class="card help-card">' +
            '<span class="help-card-icon">' + icon('help', 21) + '</span>' +
            '<h3>Besoin d\'aide rapidement ?</h3>' +
            '<p>Consultez les procédures et solutions déjà partagées par l\'équipe informatique.</p>' +
            '<div class="help-links">' +
            '<a class="help-link" href="#/base-connaissances?category=Imprimante"><span>Problème d\'imprimante</span>' + icon('chevron-right', 15) + '</a>' +
            '<a class="help-link" href="#/base-connaissances?category=Système"><span>Ordinateur lent ou mot de passe</span>' + icon('chevron-right', 15) + '</a>' +
            '<a class="help-link" href="#/base-connaissances?category=Réseau"><span>Connexion VPN ou réseau</span>' + icon('chevron-right', 15) + '</a>' +
            '<a class="help-link" href="#/base-connaissances"><span>Tous les articles</span>' + icon('arrow-right', 15) + '</a>' +
            '</div></div>';
        return welcome + kpis + '<div class="grid grid-12"><div class="span-8">' + recentCard + '</div><div class="span-4">' + helpCard + '</div></div>';
    }

    function getFilteredMyRequests(user) {
        const filters = ui.filters.mine;
        const query = normalizeText(filters.q);
        return sortInterventions(state.interventions.filter(function (item) {
            if (item.id_demandeur !== user.id) {
                return false;
            }
            if (filters.statut && item.statut !== filters.statut) {
                return false;
            }
            if (filters.priorite && item.priorite !== filters.priorite) {
                return false;
            }
            return matchesInterventionQuery(item, query);
        }), filters.sort);
    }

    function renderMyRequests(user) {
        const mine = state.interventions.filter(function (item) { return item.id_demandeur === user.id; });
        const counts = statusCounts(mine);
        const filtered = getFilteredMyRequests(user);
        const heading = pageHeading('Support', 'Mes demandes d\'intervention', 'Retrouvez l\'historique et l\'avancement de toutes vos demandes.', '<a class="btn btn-primary" href="#/nouvelle-demande">' + icon('plus', 17) + ' Nouvelle demande</a>');
        const summary = summaryGrid([
            summaryCard('ticket', 'blue', counts.total, 'Total'),
            summaryCard('clock', 'amber', counts.waiting, 'En attente'),
            summaryCard('activity', 'blue', counts.progress, 'En cours'),
            summaryCard('check-circle', 'green', counts.done, 'Terminées')
        ]);
        if (!mine.length) {
            return heading + summary + '<div class="card">' + emptyState('inbox', 'Aucune demande pour le moment', 'Décrivez votre premier incident informatique : l\'équipe support prendra le relais.', '<a class="btn btn-primary" href="#/nouvelle-demande">' + icon('plus', 16) + ' Nouvelle demande</a>') + '</div>';
        }
        const filters = ui.filters.mine;
        const filterBar = '<div class="filter-bar">' +
            filterSearchField('mine', filters.q, 'Titre, description, équipement...') +
            filterSelectField('mine', 'statut', 'Statut', filters.statut, STATUTS, 'Tous les statuts') +
            filterSelectField('mine', 'priorite', 'Priorité', filters.priorite, PRIORITES, 'Toutes les priorités') +
            filterSelectField('mine', 'sort', 'Trier par', filters.sort, [['date_desc', 'Plus récentes'], ['date_asc', 'Plus anciennes'], ['priorite', 'Priorité']], null) +
            filterResetButton('mine') +
            '</div>';
        const rows = filtered.map(function (item) {
            const technicien = getUser(item.id_technicien);
            return '<tr>' +
                '<td><a class="cell-title" href="#/interventions/' + item.id + '">#' + item.id + ' — ' + esc(item.titre) + '</a>' +
                '<span class="cell-sub">' + esc(interventionEquipmentLabel(item)) + '</span></td>' +
                '<td>' + badgePriority(item.priorite) + '</td>' +
                '<td>' + badgeStatus(item.statut) + '</td>' +
                '<td>' + (technicien ? '<div class="cell-main">' + avatarHtml(technicien, 'avatar--xs') + '<span class="cell-title">' + esc(fullName(technicien)) + '</span></div>' : '<span class="unassigned">Non affecté</span>') + '</td>' +
                '<td class="nowrap">' + esc(formatDateTime(item.date_creation)) + '</td>' +
                '<td class="text-end"><div class="row-actions"><a class="btn-icon-sm" href="#/interventions/' + item.id + '" title="Voir le détail" aria-label="Voir l\'intervention #' + item.id + '">' + icon('eye', 16) + '</a></div></td>' +
                '</tr>';
        }).join('');
        const table = '<div class="card"><div class="card-header"><div class="card-header-left"><span class="card-header-icon">' + icon('clipboard', 17) + '</span>' +
            '<div><h3 class="card-title">Historique de mes demandes</h3><p class="card-subtitle">Cliquez sur une demande pour consulter son suivi détaillé</p></div></div></div>' +
            '<div class="table-wrap"><table class="table"><thead><tr>' +
            '<th>Intervention</th><th>Priorité</th><th>Statut</th><th>Technicien</th><th>Créée le</th><th class="text-end">Actions</th>' +
            '</tr></thead><tbody>' + (rows || tableEmpty(6, 'Aucune demande ne correspond à vos filtres.')) + '</tbody></table></div></div>';
        return heading + summary + filterBar + filterSummary('mine', filtered.length, mine.length, 'demande affichée', 'demandes affichées') + table;
    }

    function renderNewRequest(user) {
        const availableEquipment = (isAdmin(user)
            ? state.equipements
            : state.equipements.filter(function (item) { return item.id_utilisateur === user.id; }))
            .slice()
            .sort(function (a, b) { return a.nom.localeCompare(b.nom, 'fr'); });
        const techniciens = state.users.filter(function (item) { return item.role === 'Technicien'; })
            .slice()
            .sort(function (a, b) { return fullName(a).localeCompare(fullName(b), 'fr'); });
        const equipmentOptions = '<option value="">Aucun équipement concerné</option>' + availableEquipment.map(function (item) {
            return '<option value="' + item.id + '">' + esc(item.nom + ' (' + item.code_inventaire + ')') + '</option>';
        }).join('');
        const technicianOptions = '<option value="">Non affecté — à déterminer</option>' + techniciens.map(function (item) {
            return '<option value="' + item.id + '">' + esc(fullName(item)) + '</option>';
        }).join('');
        const priorityOptions = [
            { value: 'Faible', cls: 'low', title: 'Faible', desc: 'Gêne mineure, pas de blocage' },
            { value: 'Moyenne', cls: 'medium', title: 'Moyenne', desc: 'Impact modéré sur le travail' },
            { value: 'Haute', cls: 'high', title: 'Haute', desc: 'Activité fortement perturbée' },
            { value: 'Critique', cls: 'critical', title: 'Critique', desc: 'Activité totalement bloquée' }
        ].map(function (option) {
            return '<label class="priority-option priority-option--' + option.cls + '">' +
                '<input type="radio" name="priorite" value="' + option.value + '"' + (option.value === 'Moyenne' ? ' checked' : '') + '>' +
                '<span class="priority-option-box"><span class="priority-dot"></span><span><span class="priority-title">' + esc(option.title) + '</span>' +
                '<span class="priority-desc">' + esc(option.desc) + '</span></span></span></label>';
        }).join('');
        const equipmentHint = availableEquipment.length
            ? (isAdmin(user) ? 'Tous les équipements du parc sont disponibles.' : 'Seuls les équipements qui vous sont affectés sont proposés.')
            : 'Aucun équipement n\'est affecté à votre profil : vous pouvez tout de même envoyer la demande.';
        const adminAssignment = isAdmin(user)
            ? '<div class="form-group"><label class="form-label" for="req-technicien">Technicien à affecter <span class="muted">(optionnel)</span></label>' +
              '<select id="req-technicien" name="id_technicien" class="select">' + technicianOptions + '</select>' +
              '<p class="form-hint">Vous pourrez modifier cette affectation depuis la fiche de l\'intervention.</p></div>'
            : '';
        const formCard = '<div class="card"><div class="card-header"><div class="card-header-left"><span class="card-header-icon">' + icon('ticket', 17) + '</span>' +
            '<div><h3 class="card-title">Décrire le problème</h3><p class="card-subtitle">Plus votre description est précise, plus la prise en charge sera rapide.</p></div></div></div>' +
            '<div class="card-body"><form data-form="create-intervention" novalidate>' +
            '<div data-form-errors></div>' +
            '<div class="form-grid">' +
            '<div class="form-group form-group--full"><label class="form-label" for="req-titre">Titre de la demande <span class="req">*</span></label>' +
            '<input type="text" class="input" id="req-titre" name="titre" maxlength="255" placeholder="Ex. : Imprimante du service RH hors ligne" required></div>' +
            '<div class="form-group form-group--full"><label class="form-label" for="req-description">Description détaillée <span class="req">*</span></label>' +
            '<textarea class="textarea" id="req-description" name="description" rows="5" placeholder="Décrivez le contexte, les symptômes et les manipulations déjà essayées..." required></textarea></div>' +
            '<div class="form-group form-group--full"><span class="form-label" id="priority-label">Priorité</span>' +
            '<div class="priority-options" role="radiogroup" aria-labelledby="priority-label">' + priorityOptions + '</div>' +
            '<p class="form-hint">Choisissez « Critique » uniquement si votre activité est totalement bloquée.</p></div>' +
            '<div class="form-group"><label class="form-label" for="req-equipement">Équipement concerné <span class="muted">(optionnel)</span></label>' +
            '<select id="req-equipement" name="id_equipement" class="select">' + equipmentOptions + '</select>' +
            '<p class="form-hint">' + esc(equipmentHint) + '</p></div>' +
            adminAssignment +
            '</div>' +
            '<div class="note-box mt-16">' + icon('shield', 18) + '<div><strong>Confidentialité :</strong> votre demande sera visible par vous-même, par l\'administrateur et par le technicien qui vous sera affecté.</div></div>' +
            '<div class="form-actions"><a class="btn btn-secondary" href="' + homeFor(user) + '">Annuler</a>' +
            '<button type="submit" class="btn btn-primary">' + icon('send', 16) + ' Envoyer la demande</button></div>' +
            '</form></div></div>';
        const tipsCard = '<div class="card help-card">' +
            '<span class="help-card-icon">' + icon('clipboard-check', 21) + '</span>' +
            '<h3>Avant d\'envoyer</h3>' +
            '<p>Quelques bonnes pratiques pour accélérer la prise en charge.</p>' +
            '<ul class="check-list">' +
            '<li>' + icon('check', 16) + '<span>Indiquez le poste ou l\'équipement concerné.</span></li>' +
            '<li>' + icon('check', 16) + '<span>Décrivez les étapes pour reproduire le problème.</span></li>' +
            '<li>' + icon('check', 16) + '<span>Mentionnez les messages d\'erreur affichés.</span></li>' +
            '<li>' + icon('check', 16) + '<span>Précisez ce que vous avez déjà essayé.</span></li>' +
            '</ul></div>';
        const kbCard = '<div class="card help-card">' +
            '<span class="help-card-icon">' + icon('book', 21) + '</span>' +
            '<h3>Un problème connu ?</h3>' +
            '<p>Consultez la base de connaissances : la solution s\'y trouve peut-être déjà.</p>' +
            '<div class="help-links">' +
            '<a class="help-link" href="#/base-connaissances?category=Imprimante"><span>Problèmes d\'imprimante</span>' + icon('chevron-right', 15) + '</a>' +
            '<a class="help-link" href="#/base-connaissances?category=Système"><span>PC lent ou mot de passe</span>' + icon('chevron-right', 15) + '</a>' +
            '<a class="help-link" href="#/base-connaissances?category=Réseau"><span>Connexion VPN ou réseau</span>' + icon('chevron-right', 15) + '</a>' +
            '<a class="help-link" href="#/base-connaissances"><span>Tous les articles</span>' + icon('arrow-right', 15) + '</a>' +
            '</div></div>';
        return '<a class="back-link" href="' + homeFor(user) + '">' + icon('arrow-left', 15) + ' Retour au tableau de bord</a>' +
            pageHeading('Support', 'Nouvelle demande d\'intervention', 'Décrivez votre incident : votre demande sera enregistrée au statut « En attente » puis prise en charge par l\'équipe informatique.') +
            '<div class="grid grid-12"><div class="span-8">' + formCard + '</div><div class="span-4"><div class="stack">' + tipsCard + kbCard + '</div></div></div>';
    }

    function getFilteredSupervision() {
        const filters = ui.filters.supervision;
        const query = normalizeText(filters.q);
        const filtered = state.interventions.filter(function (item) {
            if (filters.statut && item.statut !== filters.statut) {
                return false;
            }
            if (filters.priorite && item.priorite !== filters.priorite) {
                return false;
            }
            if (filters.technicien === 'none') {
                if (item.id_technicien) {
                    return false;
                }
            } else if (filters.technicien && item.id_technicien !== Number(filters.technicien)) {
                return false;
            }
            if (filters.departement) {
                const demandeur = getUser(item.id_demandeur);
                if (!demandeur || demandeur.departement !== filters.departement) {
                    return false;
                }
            }
            return matchesInterventionQuery(item, query);
        });
        return filtered.sort(sortByDateDesc);
    }

    function renderSupervision(user) {
        const all = state.interventions;
        const counts = statusCounts(all);
        const filtered = getFilteredSupervision();
        const filters = ui.filters.supervision;
        const techniciens = state.users.filter(function (item) { return item.role === 'Technicien'; })
            .slice()
            .sort(function (a, b) { return fullName(a).localeCompare(fullName(b), 'fr'); });
        const technicienItems = [['none', 'Non affectées']].concat(techniciens.map(function (item) {
            return [String(item.id), fullName(item)];
        }));
        const departements = Array.from(new Set(state.users.map(function (item) { return item.departement; }).filter(Boolean))).sort(function (a, b) {
            return a.localeCompare(b, 'fr');
        });
        const heading = pageHeading('Pilotage', 'Supervision des interventions', 'Consultez toutes les demandes, affectez les techniciens et suivez l\'avancement du traitement.', '<a class="btn btn-primary" href="#/nouvelle-demande">' + icon('plus', 17) + ' Nouvelle demande</a>');
        const summary = summaryGrid([
            summaryCard('ticket', 'blue', counts.total, 'Total interventions'),
            summaryCard('clock', 'amber', counts.waiting, 'En attente'),
            summaryCard('activity', 'blue', counts.progress, 'En cours'),
            summaryCard('check-circle', 'green', counts.done, 'Terminées')
        ]);
        const filterBar = '<div class="filter-bar">' +
            filterSearchField('supervision', filters.q, 'Titre, demandeur, technicien, équipement...') +
            filterSelectField('supervision', 'statut', 'Statut', filters.statut, STATUTS, 'Tous les statuts') +
            filterSelectField('supervision', 'priorite', 'Priorité', filters.priorite, PRIORITES, 'Toutes les priorités') +
            filterSelectField('supervision', 'technicien', 'Technicien', filters.technicien, technicienItems, 'Tous les techniciens') +
            filterSelectField('supervision', 'departement', 'Département', filters.departement, departements, 'Tous les départements') +
            filterResetButton('supervision') +
            '</div>';
        const rows = filtered.map(function (item) {
            const demandeur = getUser(item.id_demandeur);
            const technicien = getUser(item.id_technicien);
            const assignOptions = '<option value="">Non affecté</option>' + techniciens.map(function (tech) {
                return '<option value="' + tech.id + '"' + (item.id_technicien === tech.id ? ' selected' : '') + '>' + esc(fullName(tech)) + '</option>';
            }).join('');
            return '<tr>' +
                '<td><a class="cell-title" href="#/interventions/' + item.id + '">' + esc(item.titre) + '</a>' +
                '<span class="cell-sub">#' + item.id + ' · ' + esc(interventionEquipmentLabel(item)) + '</span></td>' +
                '<td><div class="cell-main">' + avatarHtml(demandeur, 'avatar--xs') + '<div class="cell-stack"><span class="cell-title">' + esc(fullName(demandeur)) + '</span>' +
                '<span class="cell-sub">' + esc((demandeur && demandeur.departement) || 'Département non renseigné') + '</span></div></div></td>' +
                '<td>' + badgePriority(item.priorite) + '</td>' +
                '<td>' + badgeStatus(item.statut) + '</td>' +
                '<td><select class="select select--inline" data-assign-intervention="' + item.id + '" aria-label="Technicien affecté à l\'intervention #' + item.id + '">' + assignOptions + '</select>' +
                (technicien ? '' : '<span class="cell-sub">À affecter</span>') + '</td>' +
                '<td class="nowrap">' + esc(formatDate(item.date_creation)) + '</td>' +
                '<td class="text-end"><div class="row-actions">' +
                '<a class="btn-icon-sm" href="#/interventions/' + item.id + '" title="Voir le détail" aria-label="Voir l\'intervention #' + item.id + '">' + icon('eye', 16) + '</a>' +
                '<button type="button" class="btn-icon-sm" data-action="edit-intervention" data-id="' + item.id + '" title="Modifier" aria-label="Modifier l\'intervention #' + item.id + '">' + icon('pencil', 16) + '</button>' +
                '</div></td>' +
                '</tr>';
        }).join('');
        const table = '<div class="card"><div class="card-header"><div class="card-header-left"><span class="card-header-icon">' + icon('clipboard-check', 17) + '</span>' +
            '<div><h3 class="card-title">Toutes les interventions</h3><p class="card-subtitle">Affectation rapide et accès au dossier complet</p></div></div></div>' +
            '<div class="table-wrap"><table class="table"><thead><tr>' +
            '<th>Intervention</th><th>Demandeur</th><th>Priorité</th><th>Statut</th><th>Technicien</th><th>Créée le</th><th class="text-end">Actions</th>' +
            '</tr></thead><tbody>' + (rows || tableEmpty(7, 'Aucune intervention ne correspond à vos filtres.')) + '</tbody></table></div></div>';
        return heading + summary + filterBar + filterSummary('supervision', filtered.length, all.length, 'intervention affichée', 'interventions affichées') + table;
    }

    function renderForbidden(message) {
        return '<div class="card">' + emptyState('lock', 'Accès non autorisé', message || 'Vous n\'avez pas les droits nécessaires pour consulter cette ressource.', '') + '</div>';
    }

    function renderInterventionNotFound(user) {
        return '<a class="back-link" href="' + homeFor(user) + '">' + icon('arrow-left', 15) + ' Retour</a>' +
            '<div class="card">' + emptyState('search', 'Intervention introuvable', 'Cette intervention n\'existe pas ou a été supprimée de la démonstration.', '<a class="btn btn-primary" href="' + homeFor(user) + '">Retour au tableau de bord</a>') + '</div>';
    }

    function statusStepState(index, currentIndex) {
        if (currentIndex === STATUTS.length - 1) {
            return ' is-done';
        }
        if (index < currentIndex) {
            return ' is-done';
        }
        if (index === currentIndex) {
            return ' is-current';
        }
        return '';
    }

    function renderStepper(status) {
        const currentIndex = Math.max(0, STATUTS.indexOf(status));
        const icons = ['clock', 'activity', 'check-circle'];
        return '<div class="stepper" role="list" aria-label="Avancement de l\'intervention">' + STATUTS.map(function (label, index) {
            const stateClass = statusStepState(index, currentIndex);
            return '<div class="step' + stateClass + '" role="listitem" aria-current="' + (index === currentIndex && currentIndex !== STATUTS.length - 1 ? 'step' : 'false') + '">' +
                '<span class="step-dot">' + (stateClass.indexOf('is-done') >= 0 ? icon('check', 14) : icon(icons[index], 13)) + '</span>' +
                '<span class="step-label">' + esc(label) + '</span></div>';
        }).join('') + '</div>';
    }

    function renderTimeline(actions, interventionId) {
        if (!actions.length) {
            return '<div class="timeline-empty">' + icon('message', 20) + '<span>Aucun compte rendu pour le moment. Les interventions techniques apparaîtront ici au fil du traitement.</span></div>';
        }
        return '<div class="timeline">' + actions.map(function (item) {
            const author = getUser(item.id_utilisateur);
            return '<div class="timeline-item">' +
                '<span class="timeline-marker">' + esc(author ? initials(author) : '?') + '</span>' +
                '<div class="timeline-content">' +
                '<div class="timeline-head"><span class="timeline-author">' + esc(author ? fullName(author) : 'Utilisateur supprimé') + (isTechnician(author) ? ' · Technicien' : isAdmin(author) ? ' · Administrateur' : '') + '</span>' +
                '<span class="timeline-date">' + esc(formatDateTime(item.date_intervention)) + '</span></div>' +
                '<p class="timeline-text">' + esc(item.description_action) + '</p>' +
                '</div></div>';
        }).join('') + '</div>';
    }

    function renderInterventionSide(user, intervention) {
        const canManage = canManageIntervention(user, intervention);
        const canDelete = isAdmin(user);
        const activIndex = STATUTS.indexOf(intervention.statut);
        const nextStatus = activIndex >= 0 && activIndex < STATUTS.length - 1 ? STATUTS[activIndex + 1] : null;
        const techniciens = state.users.filter(function (item) { return item.role === 'Technicien'; })
            .slice()
            .sort(function (a, b) { return fullName(a).localeCompare(fullName(b), 'fr'); });
        let buttons = '';
        let assignment = '';
        if (isAdmin(user)) {
            const techOptions = '<option value="">Non affecté</option>' + techniciens.map(function (tech) {
                return '<option value="' + tech.id + '"' + (intervention.id_technicien === tech.id ? ' selected' : '') + '>' + esc(fullName(tech)) + '</option>';
            }).join('');
            assignment = '<form data-form="assign-intervention" class="assign-form">' +
                '<input type="hidden" name="id_intervention" value="' + intervention.id + '">' +
                '<label class="form-label" for="assign-technicien">Technicien affecté</label>' +
                '<select class="select" id="assign-technicien" name="id_technicien">' + techOptions + '</select>' +
                '<button type="submit" class="btn btn-secondary btn-block mt-12">' + icon('user', 16) + ' Mettre à jour l\'affectation</button>' +
                '</form>';
        }
        if (canManage && nextStatus) {
            const label = nextStatus === 'En cours' ? 'Démarrer l\'intervention' : 'Marquer comme terminée';
            buttons += '<button type="button" class="btn btn-primary btn-block" data-action="advance-status" data-id="' + intervention.id + '">' + icon(nextStatus === 'En cours' ? 'activity' : 'check-circle', 16) + ' ' + label + '</button>';
        }
        if (canManage) {
            buttons += '<button type="button" class="btn btn-secondary btn-block" data-action="edit-intervention" data-id="' + intervention.id + '">' + icon('pencil', 16) + ' Modifier l\'intervention</button>';
        }
        if (canDelete) {
            buttons += '<button type="button" class="btn btn-outline-danger btn-block" data-action="delete-intervention" data-id="' + intervention.id + '">' + icon('trash', 16) + ' Supprimer l\'intervention</button>';
        }
        let notes = '';
        if (isAdmin(user)) {
            notes = '<p class="detail-action-note">' + icon('shield', 14) + ' En tant qu\'administrateur, vous pouvez affecter un technicien, faire évoluer le statut, modifier ou supprimer cette intervention.</p>';
        } else if (canManage) {
            notes = '<p class="detail-action-note">' + icon('wrench', 14) + ' Vous êtes le technicien affecté : ajoutez vos comptes rendus et faites évoluer le statut de l\'intervention.</p>';
        } else {
            notes = '<p class="detail-action-note">' + icon('lock', 14) + ' Seuls l\'administrateur et le technicien affecté peuvent modifier cette intervention. Vous pouvez suivre son avancement et consulter les comptes rendus.</p>';
        }
        const doneNote = intervention.statut === 'Terminée'
            ? '<div class="note-box mt-12">' + icon('check-circle', 18) + '<div><strong>Intervention terminée.</strong> Aucune action de statut supplémentaire n\'est nécessaire.</div></div>'
            : '';
        return '<div class="card"><div class="card-header"><div class="card-header-left"><span class="card-header-icon">' + icon('wrench', 17) + '</span>' +
            '<div><h3 class="card-title">Actions</h3><p class="card-subtitle">Gestion de l\'intervention</p></div></div></div>' +
            '<div class="card-body"><div class="detail-actions">' + (buttons || '') + '</div>' +
            (assignment ? '<div class="mt-16">' + assignment + '</div>' : '') +
            notes + doneNote +
            '</div></div>';
    }

    function renderInterventionDetail(user, id) {
        const intervention = getIntervention(id);
        if (!intervention) {
            return renderInterventionNotFound(user);
        }
        if (!canViewIntervention(user, intervention)) {
            return renderForbidden('Vous n\'êtes pas autorisé à consulter cette intervention.');
        }
        const demandeur = getUser(intervention.id_demandeur);
        const technicien = getUser(intervention.id_technicien);
        const equipement = getEquipement(intervention.id_equipement);
        const actions = state.actions.filter(function (item) { return item.id_intervention === intervention.id; })
            .slice()
            .sort(function (a, b) { return new Date(b.date_intervention).getTime() - new Date(a.date_intervention).getTime(); });
        const lastActivity = actions.length ? actions[0].date_intervention : intervention.date_creation;
        const backHref = isAdmin(user) ? '#/admin/supervision' : isTechnician(user) ? '#/technicien/interventions' : '#/mes-demandes';
        const backLabel = isAdmin(user) ? 'Retour à la supervision' : isTechnician(user) ? 'Retour à mes interventions' : 'Retour à mes demandes';
        const hero = '<div class="card"><div class="card-body">' +
            '<div class="detail-hero"><div class="detail-hero-main">' +
            '<p class="eyebrow">Intervention #' + intervention.id + '</p>' +
            '<h2 class="detail-title">' + esc(intervention.titre) + '</h2>' +
            '<div class="detail-badges">' + badgePriority(intervention.priorite) + badgeStatus(intervention.statut) +
            (equipement ? badgeEquipmentStatus(equipement.statut) : '') + '</div>' +
            '</div></div>' +
            '<p class="detail-description">' + esc(intervention.description) + '</p>' +
            renderStepper(intervention.statut) +
            '<div class="info-grid info-grid--three">' +
            '<div class="info-item"><span class="info-label">Demandeur</span><div class="cell-main">' + avatarHtml(demandeur, 'avatar--sm') +
            '<div class="cell-stack"><span class="cell-title">' + esc(fullName(demandeur)) + '</span><span class="cell-sub">' + esc((demandeur && demandeur.departement) || 'Département non renseigné') + '</span></div></div></div>' +
            '<div class="info-item"><span class="info-label">Technicien affecté</span>' +
            (technicien ? '<div class="cell-main">' + avatarHtml(technicien, 'avatar--sm') + '<div class="cell-stack"><span class="cell-title">' + esc(fullName(technicien)) + '</span><span class="cell-sub">Technicien</span></div></div>'
                : '<span class="info-value info-value--muted">Non affecté</span>') + '</div>' +
            '<div class="info-item"><span class="info-label">Équipement concerné</span>' +
            (equipement ? '<span class="info-value">' + esc(equipement.nom) + '</span><span class="cell-sub">' + esc(equipement.code_inventaire + ' · ' + equipement.categorie) + '</span>'
                : '<span class="info-value info-value--muted">Aucun équipement associé</span>') + '</div>' +
            '<div class="info-item"><span class="info-label">Créée le</span><span class="info-value">' + esc(formatDateTime(intervention.date_creation)) + '</span></div>' +
            '<div class="info-item"><span class="info-label">Résolue le</span>' +
            (intervention.date_resolution ? '<span class="info-value">' + esc(formatDateTime(intervention.date_resolution)) + '</span>'
                : '<span class="info-value info-value--muted">En cours de traitement</span>') + '</div>' +
            '<div class="info-item"><span class="info-label">Dernière activité</span><span class="info-value">' + esc(formatDateTime(lastActivity)) + '</span></div>' +
            '</div></div></div>';
        const timelineCard = '<div class="card"><div class="card-header"><div class="card-header-left"><span class="card-header-icon">' + icon('message', 17) + '</span>' +
            '<div><h3 class="card-title">Journal d\'intervention</h3><p class="card-subtitle">' + actions.length + ' compte' + (actions.length > 1 ? 's' : '') + ' rendu' + (actions.length > 1 ? 's' : '') + ' technique' + (actions.length > 1 ? 's' : '') + '</p></div></div></div>' +
            '<div class="card-body">' + renderTimeline(actions, intervention.id) + '</div></div>';
        const canManage = canManageIntervention(user, intervention);
        const addActionCard = canManage
            ? '<div class="card"><div class="card-body">' +
              '<form data-form="add-action" novalidate>' +
              '<input type="hidden" name="id_intervention" value="' + intervention.id + '">' +
              '<h3 class="form-card-title">' + icon('message', 17) + ' Ajouter un compte rendu</h3>' +
              '<div data-form-errors></div>' +
              '<div class="form-group"><label class="form-label" for="action-description">Compte rendu technique <span class="req">*</span></label>' +
              '<textarea class="textarea" id="action-description" name="description_action" rows="3" placeholder="Décrivez les opérations réalisées, les diagnostics et les prochaines étapes..." required></textarea>' +
              '<p class="form-hint">Le compte rendu sera horodaté automatiquement et visible par le demandeur et l\'administrateur.</p></div>' +
              '<div class="form-actions"><button type="submit" class="btn btn-primary">' + icon('send', 16) + ' Ajouter au journal</button></div>' +
              '</form></div></div>'
            : '';
        const side = renderInterventionSide(user, intervention);
        return '<a class="back-link" href="' + backHref + '">' + icon('arrow-left', 15) + ' ' + backLabel + '</a>' +
            '<div class="grid grid-12"><div class="span-8"><div class="stack">' + hero + timelineCard + addActionCard + '</div></div>' +
            '<div class="span-4">' + side + '</div></div>';
    }

    function assignedInterventions(user) {
        return state.interventions.filter(function (item) { return item.id_technicien === user.id; });
    }

    function nextStatusFor(status) {
        const index = STATUTS.indexOf(status);
        return index >= 0 && index < STATUTS.length - 1 ? STATUTS[index + 1] : null;
    }

    function renderTechTaskRows(items) {
        if (!items.length) {
            return '<div class="card-body">' + emptyState('check-circle', 'Aucune tâche en attente', 'Toutes vos interventions affectées sont terminées. Consultez votre historique pour retrouver vos dossiers clôturés.', '<a class="btn btn-secondary btn-sm" href="#/technicien/interventions">Voir toutes mes interventions</a>') + '</div>';
        }
        return '<div class="task-list">' + items.map(function (item) {
            const demandeur = getUser(item.id_demandeur);
            const equipement = getEquipement(item.id_equipement);
            return '<div class="task-row">' +
                '<div class="task-main">' +
                '<span class="task-title">' + esc(item.titre) + '</span>' +
                '<div class="task-meta"><span>#' + item.id + '</span><span class="meta-sep"></span><span>' + esc(fullName(demandeur)) + '</span>' +
                (equipement ? '<span class="meta-sep"></span><span>' + esc(equipement.nom) + '</span>' : '') +
                '<span class="meta-sep"></span><span>' + esc(formatDate(item.date_creation)) + '</span></div>' +
                '<div class="task-badges">' + badgePriority(item.priorite) + badgeStatus(item.statut) + '</div>' +
                '</div>' +
                '<div class="task-side"><a class="btn btn-secondary btn-sm" href="#/interventions/' + item.id + '">Ouvrir' + icon('arrow-right', 15) + '</a></div>' +
                '</div>';
        }).join('') + '</div>';
    }

    function renderTechDashboard(user) {
        const assigned = assignedInterventions(user);
        const counts = statusCounts(assigned);
        const active = assigned.filter(function (item) { return item.statut !== 'Terminée'; })
            .slice()
            .sort(function (a, b) {
                return priorityRank(a.priorite) - priorityRank(b.priorite) || sortByDateDesc(a, b);
            });
        const donePct = counts.total ? Math.round(counts.done / counts.total * 100) : 0;
        const heading = pageHeading('Espace technicien', 'Tableau de bord', 'Retrouvez vos interventions affectées, leur priorité et leur avancement.', '<a class="btn btn-primary" href="#/technicien/interventions">' + icon('wrench', 17) + ' Toutes mes interventions</a>');
        const kpis = '<div class="kpi-grid">' +
            kpiCard('ticket', 'blue', counts.total, 'Interventions affectées', 'Toutes périodes confondues', 'Total') +
            kpiCard('clock', 'amber', counts.waiting, 'En attente', 'À démarrer', 'À traiter') +
            kpiCard('activity', 'blue', counts.progress, 'En cours', 'En cours de traitement', 'En cours') +
            kpiCard('check-circle', 'green', counts.done, 'Terminées', 'Interventions clôturées', 'Clôturées') +
            '</div>';
        const queueCard = '<div class="card"><div class="card-header"><div class="card-header-left"><span class="card-header-icon">' + icon('wrench', 17) + '</span>' +
            '<div><h3 class="card-title">File de traitement</h3><p class="card-subtitle">' + active.length + ' intervention' + (active.length > 1 ? 's' : '') + ' active' + (active.length > 1 ? 's' : '') + ' · triées par priorité</p></div></div>' +
            '<div class="card-header-action"><a class="link-arrow" href="#/technicien/interventions">Tout voir' + icon('arrow-right', 15) + '</a></div></div>' +
            '<div class="card-body card-body--flush">' + renderTechTaskRows(active) + '</div></div>';
        const progressCard = '<div class="card"><div class="card-header"><div class="card-header-left"><span class="card-header-icon">' + icon('pie-chart', 17) + '</span>' +
            '<div><h3 class="card-title">Mon avancement</h3><p class="card-subtitle">Interventions affectées</p></div></div></div>' +
            '<div class="card-body"><div class="progress-layout">' +
            '<div class="progress-ring" style="--progress: ' + donePct + '" role="img" aria-label="' + donePct + ' % des interventions affectées sont terminées">' +
            '<div class="progress-ring-inner"><span class="progress-ring-value">' + donePct + ' %</span><span class="progress-ring-label">Terminées</span></div></div>' +
            '<div class="progress-legend">' +
            '<div class="legend-item"><span class="legend-label"><span class="legend-dot legend-dot--amber"></span>En attente</span><span class="legend-value">' + counts.waiting + '</span></div>' +
            '<div class="legend-item"><span class="legend-label"><span class="legend-dot legend-dot--blue"></span>En cours</span><span class="legend-value">' + counts.progress + '</span></div>' +
            '<div class="legend-item"><span class="legend-label"><span class="legend-dot legend-dot--green"></span>Terminées</span><span class="legend-value">' + counts.done + '</span></div>' +
            '</div></div></div></div>';
        const helpCard = '<div class="card help-card"><span class="help-card-icon">' + icon('book', 21) + '</span>' +
            '<h3>Ressources utiles</h3><p>Retrouvez les procédures de dépannage et les bonnes pratiques de l\'équipe informatique.</p>' +
            '<div class="help-links">' +
            '<a class="help-link" href="#/base-connaissances?category=Imprimante"><span>Dépannage imprimantes</span>' + icon('chevron-right', 15) + '</a>' +
            '<a class="help-link" href="#/base-connaissances?category=Réseau"><span>Accès réseau et VPN</span>' + icon('chevron-right', 15) + '</a>' +
            '<a class="help-link" href="#/base-connaissances"><span>Tous les articles</span>' + icon('arrow-right', 15) + '</a>' +
            '</div></div>';
        return heading + kpis + '<div class="grid grid-12"><div class="span-8">' + queueCard + '</div><div class="span-4"><div class="stack">' + progressCard + helpCard + '</div></div></div>';
    }

    function getFilteredTechInterventions(user) {
        const filters = ui.filters.tech;
        const query = normalizeText(filters.q);
        const filtered = assignedInterventions(user).filter(function (item) {
            if (filters.statut && item.statut !== filters.statut) {
                return false;
            }
            if (filters.priorite && item.priorite !== filters.priorite) {
                return false;
            }
            return matchesInterventionQuery(item, query);
        });
        return sortInterventions(filtered, filters.sort);
    }

    function renderTechInterventions(user) {
        const assigned = assignedInterventions(user);
        const counts = statusCounts(assigned);
        const filtered = getFilteredTechInterventions(user);
        const filters = ui.filters.tech;
        const heading = pageHeading('Espace technicien', 'Mes interventions', 'Consultez les demandes qui vous sont affectées et faites avancer leur traitement.', '<a class="btn btn-secondary" href="#/technicien/dashboard">' + icon('dashboard', 17) + ' Tableau de bord</a>');
        const summary = summaryGrid([
            summaryCard('ticket', 'blue', counts.total, 'Total affecté'),
            summaryCard('clock', 'amber', counts.waiting, 'En attente'),
            summaryCard('activity', 'blue', counts.progress, 'En cours'),
            summaryCard('check-circle', 'green', counts.done, 'Terminées')
        ]);
        if (!assigned.length) {
            return heading + summary + '<div class="card">' + emptyState('wrench', 'Aucune intervention affectée', 'Aucune demande ne vous est actuellement affectée. L\'administrateur peut vous attribuer des interventions depuis la supervision.', '<a class="btn btn-secondary" href="#/base-connaissances">' + icon('book', 16) + ' Consulter la base de connaissances</a>') + '</div>';
        }
        const filterBar = '<div class="filter-bar">' +
            filterSearchField('tech', filters.q, 'Titre, demandeur, équipement...') +
            filterSelectField('tech', 'statut', 'Statut', filters.statut, STATUTS, 'Tous les statuts') +
            filterSelectField('tech', 'priorite', 'Priorité', filters.priorite, PRIORITES, 'Toutes les priorités') +
            filterSelectField('tech', 'sort', 'Trier par', filters.sort, [['date_desc', 'Plus récentes'], ['date_asc', 'Plus anciennes'], ['priorite', 'Priorité']], null) +
            filterResetButton('tech') +
            '</div>';
        const rows = filtered.map(function (item) {
            const demandeur = getUser(item.id_demandeur);
            const nextStatus = nextStatusFor(item.statut);
            let quickAction = '';
            if (nextStatus) {
                const quickLabel = nextStatus === 'En cours' ? 'Démarrer' : 'Terminer';
                quickAction = '<button type="button" class="btn btn-sm ' + (nextStatus === 'Terminée' ? 'btn-primary' : 'btn-secondary') + '" data-action="advance-status" data-id="' + item.id + '">' +
                    icon(nextStatus === 'En cours' ? 'activity' : 'check', 14) + ' ' + quickLabel + '</button>';
            }
            return '<tr>' +
                '<td><a class="cell-title" href="#/interventions/' + item.id + '">' + esc(item.titre) + '</a>' +
                '<span class="cell-sub">#' + item.id + ' · ' + esc(interventionEquipmentLabel(item)) + '</span></td>' +
                '<td><div class="cell-main">' + avatarHtml(demandeur, 'avatar--xs') + '<div class="cell-stack"><span class="cell-title">' + esc(fullName(demandeur)) + '</span>' +
                '<span class="cell-sub">' + esc((demandeur && demandeur.departement) || 'Département non renseigné') + '</span></div></div></td>' +
                '<td>' + badgePriority(item.priorite) + '</td>' +
                '<td>' + badgeStatus(item.statut) + '</td>' +
                '<td class="nowrap">' + esc(formatDate(item.date_creation)) + '</td>' +
                '<td class="text-end"><div class="row-actions">' + quickAction +
                '<a class="btn-icon-sm" href="#/interventions/' + item.id + '" title="Voir le détail" aria-label="Voir l\'intervention #' + item.id + '">' + icon('eye', 16) + '</a>' +
                '</div></td>' +
                '</tr>';
        }).join('');
        const table = '<div class="card"><div class="card-header"><div class="card-header-left"><span class="card-header-icon">' + icon('clipboard-check', 17) + '</span>' +
            '<div><h3 class="card-title">Interventions qui m\'ont été affectées</h3><p class="card-subtitle">Cliquez sur une intervention pour gérer son déroulement</p></div></div></div>' +
            '<div class="table-wrap"><table class="table"><thead><tr>' +
            '<th>Intervention</th><th>Demandeur</th><th>Priorité</th><th>Statut</th><th>Créée le</th><th class="text-end">Actions</th>' +
            '</tr></thead><tbody>' + (rows || tableEmpty(6, 'Aucune intervention ne correspond à vos filtres.')) + '</tbody></table></div></div>';
        return heading + summary + filterBar + filterSummary('tech', filtered.length, assigned.length, 'intervention affichée', 'interventions affichées') + table;
    }

    function getFilteredArticles() {
        const filters = ui.filters.kb;
        const query = normalizeText(filters.q);
        return state.articles.filter(function (article) {
            if (filters.category && filters.category !== 'Toutes' && article.categorie !== filters.category) {
                return false;
            }
            if (!query) {
                return true;
            }
            const author = getUser(article.id_auteur);
            return [article.titre, article.probleme, article.solution, article.categorie, fullName(author)].some(function (value) {
                return normalizeText(value).includes(query);
            });
        }).slice().sort(function (a, b) {
            return new Date(b.created_at).getTime() - new Date(a.created_at).getTime();
        });
    }

    function renderKbCard(article) {
        const author = getUser(article.id_auteur);
        const tone = kbTone(article.categorie);
        return '<a class="kb-card" href="#/base-connaissances/' + article.id + '">' +
            '<div class="kb-card-top"><span class="category-chip category-chip--' + tone + '">' + esc(article.categorie) + '</span>' +
            '<span class="kb-date">' + icon('calendar', 13) + ' ' + esc(formatDate(article.created_at)) + '</span></div>' +
            '<h3 class="kb-card-title">' + esc(article.titre) + '</h3>' +
            '<p class="kb-card-excerpt">' + esc(article.probleme) + '</p>' +
            '<div class="kb-card-footer">' +
            '<span class="kb-author">' + avatarHtml(author, 'avatar--xs') + '<span class="kb-author-name">' + esc(fullName(author)) + '</span></span>' +
            '<span class="kb-date">Lire l\'article' + icon('arrow-right', 13) + '</span>' +
            '</div></a>';
    }

    function renderKb(user) {
        const filters = ui.filters.kb;
        const filtered = getFilteredArticles();
        const total = state.articles.length;
        const categories = ['Toutes'].concat(KB_CATEGORIES);
        const hero = '<section class="kb-hero" aria-labelledby="kb-hero-title">' +
            '<div class="kb-hero-copy"><span class="kb-hero-icon">' + icon('book', 24) + '</span>' +
            '<div><h2 class="kb-hero-title" id="kb-hero-title">Base de connaissances</h2>' +
            '<p class="kb-hero-text">Solutions, procédures et bonnes pratiques pour résoudre vos incidents informatiques courants.</p></div></div>' +
            '<div class="kb-search">' + icon('search', 18) +
            '<input type="search" class="input" id="kb-search-input" data-filter="q" data-scope="kb" value="' + esc(filters.q) + '" placeholder="Rechercher un symptôme, un logiciel, une solution..." aria-label="Rechercher dans la base de connaissances" autocomplete="off">' +
            '</div></section>';
        const pills = '<div class="category-pills" role="group" aria-label="Filtrer par catégorie">' + categories.map(function (category) {
            const active = filters.category === category || (!filters.category && category === 'Toutes');
            return '<button type="button" class="category-pill' + (active ? ' is-active' : '') + '" data-action="kb-category" data-category="' + esc(category) + '" aria-pressed="' + (active ? 'true' : 'false') + '">' + esc(category) + '</button>';
        }).join('') + '</div>';
        const toolbar = '<div class="kb-toolbar">' + pills +
            (isAdmin(user) ? '<button type="button" class="btn btn-primary btn-sm" data-action="new-article">' + icon('plus', 15) + ' Nouvel article</button>' : '') +
            '</div>';
        const summary = '<div class="filter-summary"><span><strong>' + filtered.length + '</strong> article' + (filtered.length > 1 ? 's' : '') + ' sur ' + total + '</span>' +
            (hasNonDefaultFilter('kb') ? '<button type="button" class="btn btn-sm btn-secondary" data-action="clear-filters" data-scope="kb">' + icon('refresh', 14) + ' Réinitialiser</button>' : '') + '</div>';
        let content;
        if (!filtered.length) {
            const emptyActions = hasNonDefaultFilter('kb')
                ? '<button type="button" class="btn btn-secondary" data-action="clear-filters" data-scope="kb">' + icon('refresh', 16) + ' Réinitialiser les filtres</button>'
                : (isAdmin(user) ? '<button type="button" class="btn btn-primary" data-action="new-article">' + icon('plus', 16) + ' Créer un premier article</button>' : '<a class="btn btn-primary" href="#/nouvelle-demande">' + icon('plus', 16) + ' Créer une demande</a>');
            content = '<div class="card">' + emptyState('book', total ? 'Aucun article ne correspond à votre recherche' : 'Aucun article pour le moment', total ? 'Essayez d\'autres mots-clés ou choisissez une autre catégorie.' : 'La base de connaissances est vide. Les administrateurs peuvent publier des solutions et procédures.', emptyActions) + '</div>';
        } else {
            content = '<div class="kb-grid">' + filtered.map(renderKbCard).join('') + '</div>';
        }
        return hero + toolbar + summary + content;
    }

    function renderArticleNotFound(user) {
        return '<a class="back-link" href="#/base-connaissances">' + icon('arrow-left', 15) + ' Retour à la base de connaissances</a>' +
            '<div class="card">' + emptyState('book', 'Article introuvable', 'Cet article n\'existe pas ou a été supprimé de la base de connaissances.', '<a class="btn btn-primary" href="#/base-connaissances">Retour aux articles</a>') + '</div>';
    }

    function renderArticleDetail(user, id) {
        const article = getArticle(id);
        if (!article) {
            return renderArticleNotFound(user);
        }
        const author = getUser(article.id_auteur);
        const tone = kbTone(article.categorie);
        const main = '<article class="card article-card">' +
            '<div class="article-header">' +
            '<span class="category-chip category-chip--' + tone + '">' + esc(article.categorie) + '</span>' +
            '<h1 class="article-title">' + esc(article.titre) + '</h1>' +
            '<div class="article-meta">' +
            '<span class="article-author">' + avatarHtml(author, 'avatar--xs') + '<span>' + esc(fullName(author)) + (author ? ' · ' + esc(author.role) : '') + '</span></span>' +
            '<span class="article-meta-item">' + icon('calendar', 14) + ' Publié le ' + esc(formatDate(article.created_at)) + '</span>' +
            '<span class="article-meta-item">' + icon('book', 14) + ' Article #' + article.id + '</span>' +
            '</div></div>' +
            '<section class="article-section" aria-labelledby="article-problem-title">' +
            '<h2 class="article-section-title" id="article-problem-title">' + iconTile('alert-triangle', 'amber', 'sm') + ' Problème signalé</h2>' +
            '<p class="article-text article-problem">' + esc(article.probleme) + '</p>' +
            '</section>' +
            '<section class="article-section" aria-labelledby="article-solution-title">' +
            '<h2 class="article-section-title" id="article-solution-title">' + iconTile('lightbulb', 'green', 'sm') + ' Solution recommandée</h2>' +
            '<p class="article-text article-solution">' + esc(article.solution) + '</p>' +
            '</section>' +
            '</article>';
        const helpSide = '<div class="card article-side-card">' +
            '<h3 class="article-side-title">Un problème similaire ?</h3>' +
            '<p class="article-side-text">Si la solution ne fonctionne pas ou si votre situation est différente, créez une demande d\'intervention pour être pris en charge par un technicien.</p>' +
            '<div class="article-side-actions">' +
            '<a class="btn btn-primary btn-block" href="#/nouvelle-demande">' + icon('plus', 16) + ' Créer une demande</a>' +
            '<a class="btn btn-secondary btn-block" href="#/base-connaissances">' + icon('arrow-left', 16) + ' Tous les articles</a>' +
            '</div></div>';
        const adminSide = isAdmin(user)
            ? '<div class="card article-side-card">' +
              '<h3 class="article-side-title">Gestion de l\'article</h3>' +
              '<p class="article-side-text">En tant qu\'administrateur, vous pouvez mettre à jour le contenu ou supprimer cet article de la base de connaissances.</p>' +
              '<div class="article-side-actions">' +
              '<button type="button" class="btn btn-secondary btn-block" data-action="edit-article" data-id="' + article.id + '">' + icon('pencil', 16) + ' Modifier l\'article</button>' +
              '<button type="button" class="btn btn-outline-danger btn-block" data-action="delete-article" data-id="' + article.id + '">' + icon('trash', 16) + ' Supprimer l\'article</button>' +
              '</div></div>'
            : '<div class="card article-side-card">' +
              '<h3 class="article-side-title">Article publié par le support</h3>' +
              '<p class="article-side-text">Cette solution est maintenue par l\'équipe informatique. Si elle vous a été utile, vous pouvez la retrouver à tout moment depuis la base de connaissances.</p>' +
              '<div class="article-side-actions"><a class="btn btn-secondary btn-block" href="#/base-connaissances?category=' + encodeURIComponent(article.categorie) + '">' + icon('book', 16) + ' Articles similaires</a></div>' +
              '</div>';
        return '<a class="back-link" href="#/base-connaissances">' + icon('arrow-left', 15) + ' Retour à la base de connaissances</a>' +
            '<div class="article-layout">' + main + '<aside class="article-side" aria-label="Actions et informations">' + helpSide + adminSide + '</aside></div>';
    }

    function openArticleModal(articleId) {
        const editing = articleId !== undefined && articleId !== null && articleId !== '';
        const article = editing ? getArticle(articleId) : null;
        if (editing && !article) {
            showToast('Article introuvable.', 'danger');
            return;
        }
        const categoryOptions = optionsHtml(KB_CATEGORIES, article ? article.categorie : 'Général');
        showModal({
            size: 'lg',
            header: modalHeader(editing ? 'Modifier l\'article' : 'Nouvel article', editing ? 'Mettre à jour le contenu de l\'article.' : 'Publier une nouvelle solution dans la base de connaissances.'),
            body: '<div class="modal-body"><form id="article-form" data-form="article-modal" novalidate>' +
                (editing ? '<input type="hidden" name="id" value="' + article.id + '">' : '') +
                '<div data-form-errors></div>' +
                '<div class="form-grid">' +
                '<div class="form-group form-group--full"><label class="form-label" for="article-titre">Titre de l\'article <span class="req">*</span></label>' +
                '<input type="text" class="input" id="article-titre" name="titre" maxlength="255" value="' + esc(article ? article.titre : '') + '" placeholder="Ex. : Imprimante hors ligne" required></div>' +
                '<div class="form-group form-group--full"><label class="form-label" for="article-categorie">Catégorie <span class="req">*</span></label>' +
                '<select class="select" id="article-categorie" name="categorie" required>' + categoryOptions + '</select></div>' +
                '<div class="form-group form-group--full"><label class="form-label" for="article-probleme">Problème / symptômes <span class="req">*</span></label>' +
                '<textarea class="textarea" id="article-probleme" name="probleme" rows="4" placeholder="Décrivez le problème ou les symptômes concernés..." required>' + esc(article ? article.probleme : '') + '</textarea></div>' +
                '<div class="form-group form-group--full"><label class="form-label" for="article-solution">Solution recommandée <span class="req">*</span></label>' +
                '<textarea class="textarea" id="article-solution" name="solution" rows="6" placeholder="Décrivez les étapes de résolution, de préférence numérotées..." required>' + esc(article ? article.solution : '') + '</textarea></div>' +
                '</div></form></div>',
            footer: '<div class="modal-footer"><button type="button" class="btn btn-secondary" data-action="close-modal">Annuler</button>' +
                '<button type="submit" form="article-form" class="btn btn-primary">' + icon(editing ? 'pencil' : 'plus', 16) + ' ' + (editing ? 'Enregistrer les modifications' : 'Publier l\'article') + '</button></div>',
            focusSelector: '#article-titre'
        });
    }

    function userResourceCounts(userId) {
        const created = state.interventions.filter(function (item) { return item.id_demandeur === userId; })
            .slice().sort(sortByDateDesc);
        const assigned = state.interventions.filter(function (item) { return item.id_technicien === userId; })
            .slice().sort(sortByDateDesc);
        const equipements = state.equipements.filter(function (item) { return item.id_utilisateur === userId; })
            .slice().sort(function (a, b) { return a.nom.localeCompare(b.nom, 'fr'); });
        const actions = state.actions.filter(function (item) { return item.id_utilisateur === userId; })
            .slice().sort(function (a, b) { return new Date(b.date_intervention).getTime() - new Date(a.date_intervention).getTime(); });
        const articles = state.articles.filter(function (item) { return item.id_auteur === userId; })
            .slice().sort(function (a, b) { return new Date(b.created_at).getTime() - new Date(a.created_at).getTime(); });
        return { created: created, assigned: assigned, equipements: equipements, actions: actions, articles: articles };
    }

    function userDependencySummary(deps) {
        const parts = [];
        if (deps.created.length) parts.push(deps.created.length + ' intervention' + (deps.created.length > 1 ? 's' : '') + ' demandée' + (deps.created.length > 1 ? 's' : ''));
        if (deps.assigned.length) parts.push(deps.assigned.length + ' intervention' + (deps.assigned.length > 1 ? 's' : '') + ' affectée' + (deps.assigned.length > 1 ? 's' : ''));
        if (deps.equipements.length) parts.push(deps.equipements.length + ' équipement' + (deps.equipements.length > 1 ? 's' : ''));
        if (deps.actions.length) parts.push(deps.actions.length + ' action' + (deps.actions.length > 1 ? 's' : '') + ' technique' + (deps.actions.length > 1 ? 's' : ''));
        if (deps.articles.length) parts.push(deps.articles.length + ' article' + (deps.articles.length > 1 ? 's' : ''));
        return parts.join(', ');
    }

    function showBlockedModal(title, text) {
        showModal({
            size: 'sm',
            header: modalHeader(title),
            body: '<div class="modal-body"><div class="confirm-body">' +
                '<span class="confirm-icon tone-amber">' + icon('alert-triangle', 21) + '</span>' +
                '<p class="confirm-text">' + text + '</p></div></div>',
            footer: '<div class="modal-footer"><button type="button" class="btn btn-primary" data-action="close-modal">Compris</button></div>',
            focusSelector: '.modal-footer [data-action="close-modal"]'
        });
    }

    function linkedInterventionList(items) {
        return '<ul class="linked-list">' + items.map(function (item) {
            return '<li class="linked-item"><a href="#/interventions/' + item.id + '"><span>#' + item.id + ' · ' + esc(item.titre) + '</span><span class="nowrap">' + badgeStatus(item.statut) + '</span></a></li>';
        }).join('') + '</ul>';
    }

    function getFilteredUsers() {
        const filters = ui.filters.users;
        const query = normalizeText(filters.q);
        return state.users.filter(function (item) {
            if (filters.role && item.role !== filters.role) {
                return false;
            }
            if (!query) {
                return true;
            }
            return [item.nom, item.prenom, fullName(item), item.email, item.role, item.departement].some(function (value) {
                return normalizeText(value).includes(query);
            });
        }).slice().sort(function (a, b) {
            return fullName(a).localeCompare(fullName(b), 'fr');
        });
    }

    function renderUsers(user) {
        const filters = ui.filters.users;
        const filtered = getFilteredUsers();
        const total = state.users.length;
        const heading = pageHeading('Administration', 'Gestion des utilisateurs', 'Créez les comptes, attribuez les rôles et consultez les ressources associées à chaque utilisateur.', '<button type="button" class="btn btn-primary" data-action="new-user">' + icon('plus', 17) + ' Nouvel utilisateur</button>');
        const summary = summaryGrid([
            summaryCard('users', 'blue', total, 'Utilisateurs'),
            summaryCard('shield', 'purple', state.users.filter(function (item) { return item.role === 'Administrateur'; }).length, 'Administrateurs'),
            summaryCard('wrench', 'blue', state.users.filter(function (item) { return item.role === 'Technicien'; }).length, 'Techniciens'),
            summaryCard('user', 'green', state.users.filter(function (item) { return item.role === 'Employé'; }).length, 'Employés')
        ]);
        const filterBar = '<div class="filter-bar">' +
            filterSearchField('users', filters.q, 'Nom, prénom, email, département...') +
            filterSelectField('users', 'role', 'Rôle', filters.role, ROLES, 'Tous les rôles') +
            filterResetButton('users') +
            '</div>';
        const rows = filtered.map(function (item) {
            const deps = userResourceCounts(item.id);
            const activities = [];
            if (deps.created.length) activities.push(deps.created.length + ' demande' + (deps.created.length > 1 ? 's' : '') + ' créée' + (deps.created.length > 1 ? 's' : ''));
            if (deps.assigned.length) activities.push(deps.assigned.length + ' affectée' + (deps.assigned.length > 1 ? 's' : ''));
            if (deps.equipements.length) activities.push(deps.equipements.length + ' équipement' + (deps.equipements.length > 1 ? 's' : ''));
            if (deps.actions.length) activities.push(deps.actions.length + ' action' + (deps.actions.length > 1 ? 's' : ''));
            if (deps.articles.length) activities.push(deps.articles.length + ' article' + (deps.articles.length > 1 ? 's' : ''));
            const isSelf = item.id === user.id;
            return '<tr>' +
                '<td><div class="cell-main">' + avatarHtml(item, 'avatar--sm') + '<div class="cell-stack">' +
                '<span class="cell-title">' + esc(fullName(item)) + (isSelf ? ' <span class="you-tag">Vous</span>' : '') + '</span>' +
                '<span class="cell-sub">' + esc(item.email) + '</span></div></div></td>' +
                '<td>' + badgeRole(item.role) + '</td>' +
                '<td>' + (item.departement ? esc(item.departement) : '<span class="unassigned">Non renseigné</span>') + '</td>' +
                '<td>' + (activities.length ? esc(activities.join(' · ')) : '<span class="unassigned">Aucune activité</span>') + '</td>' +
                '<td class="text-end"><div class="row-actions">' +
                '<button type="button" class="btn-icon-sm" data-action="view-user" data-id="' + item.id + '" title="Voir le profil" aria-label="Voir le profil de ' + esc(fullName(item)) + '">' + icon('eye', 16) + '</button>' +
                '<button type="button" class="btn-icon-sm" data-action="edit-user" data-id="' + item.id + '" title="Modifier" aria-label="Modifier ' + esc(fullName(item)) + '">' + icon('pencil', 16) + '</button>' +
                '<button type="button" class="btn-icon-sm btn-icon-danger" data-action="delete-user" data-id="' + item.id + '" title="' + (isSelf ? 'Impossible de supprimer votre propre compte' : 'Supprimer') + '" aria-label="' + (isSelf ? 'Impossible de supprimer votre propre compte' : 'Supprimer ' + esc(fullName(item))) + '"' + (isSelf ? ' disabled' : '') + '>' + icon('trash', 16) + '</button>' +
                '</div></td>' +
                '</tr>';
        }).join('');
        const table = '<div class="card"><div class="card-header"><div class="card-header-left"><span class="card-header-icon">' + icon('users', 17) + '</span>' +
            '<div><h3 class="card-title">Comptes utilisateurs</h3><p class="card-subtitle">' + total + ' compte' + (total > 1 ? 's' : '') + ' enregistré' + (total > 1 ? 's' : '') + '</p></div></div></div>' +
            '<div class="table-wrap"><table class="table"><thead><tr>' +
            '<th>Utilisateur</th><th>Rôle</th><th>Département</th><th>Activité</th><th class="text-end">Actions</th>' +
            '</tr></thead><tbody>' + (rows || tableEmpty(5, 'Aucun utilisateur ne correspond à vos filtres.')) + '</tbody></table></div></div>';
        return heading + summary + filterBar + filterSummary('users', filtered.length, total, 'utilisateur affiché', 'utilisateurs affichés') + table;
    }

    function openUserDetailModal(userId) {
        const target = getUser(userId);
        if (!target) {
            showToast('Utilisateur introuvable.', 'danger');
            return;
        }
        const deps = userResourceCounts(target.id);
        let sections = '';
        if (deps.created.length) {
            sections += '<h4 class="modal-section-title">Demandes créées (' + deps.created.length + ')</h4>' + linkedInterventionList(deps.created);
        }
        if (deps.assigned.length) {
            sections += '<h4 class="modal-section-title">Interventions affectées (' + deps.assigned.length + ')</h4>' + linkedInterventionList(deps.assigned);
        }
        if (deps.equipements.length) {
            sections += '<h4 class="modal-section-title">Équipements affectés (' + deps.equipements.length + ')</h4><ul class="linked-list">' + deps.equipements.map(function (item) {
                return '<li class="linked-item"><a href="#/equipements"><span>' + esc(item.nom) + ' · ' + esc(item.code_inventaire) + '</span><span class="nowrap">' + badgeEquipmentStatus(item.statut) + '</span></a></li>';
            }).join('') + '</ul>';
        }
        if (deps.actions.length) {
            sections += '<h4 class="modal-section-title">Actions techniques (' + deps.actions.length + ')</h4><ul class="linked-list">' + deps.actions.map(function (item) {
                const intervention = getIntervention(item.id_intervention);
                return '<li class="linked-item"><a href="#/interventions/' + item.id_intervention + '"><span>' + (intervention ? esc(intervention.titre) : 'Intervention supprimée') + '</span><span class="nowrap">' + esc(formatDate(item.date_intervention)) + '</span></a></li>';
            }).join('') + '</ul>';
        }
        if (deps.articles.length) {
            sections += '<h4 class="modal-section-title">Articles publiés (' + deps.articles.length + ')</h4><ul class="linked-list">' + deps.articles.map(function (item) {
                return '<li class="linked-item"><a href="#/base-connaissances/' + item.id + '"><span>' + esc(item.titre) + '</span><span class="nowrap">' + esc(formatDate(item.created_at)) + '</span></a></li>';
            }).join('') + '</ul>';
        }
        if (!sections) {
            sections = '<div class="note-box mt-16">' + icon('info', 18) + '<div><strong>Aucune ressource liée.</strong> Ce compte n\'a encore créé ni pris en charge de demande, d\'équipement, d\'action ou d\'article.</div></div>';
        }
        const body = '<div class="modal-body">' +
            '<div class="profile-head">' + avatarHtml(target, 'avatar--lg') +
            '<div><h3 class="profile-head-name">' + esc(fullName(target)) + '</h3>' +
            '<div class="profile-head-role">' + badgeRole(target.role) +
            '<span>' + icon('building', 14) + ' ' + esc(target.departement || 'Département non renseigné') + '</span>' +
            '<span>' + icon('mail', 14) + ' ' + esc(target.email) + '</span></div></div></div>' +
            '<div class="mini-stats">' +
            '<div class="mini-stat"><span class="mini-stat-value">' + deps.created.length + '</span><span class="mini-stat-label">Demandes créées</span></div>' +
            '<div class="mini-stat"><span class="mini-stat-value">' + deps.assigned.length + '</span><span class="mini-stat-label">Affectées</span></div>' +
            '<div class="mini-stat"><span class="mini-stat-value">' + deps.equipements.length + '</span><span class="mini-stat-label">Équipements</span></div>' +
            '<div class="mini-stat"><span class="mini-stat-value">' + (deps.actions.length + deps.articles.length) + '</span><span class="mini-stat-label">Actions / articles</span></div>' +
            '</div>' + sections + '</div>';
        showModal({
            size: 'lg',
            header: modalHeader('Profil utilisateur', 'Ressources et activité de ' + fullName(target)),
            body: body,
            footer: '<div class="modal-footer"><button type="button" class="btn btn-secondary" data-action="close-modal">Fermer</button>' +
                '<button type="button" class="btn btn-primary" data-action="edit-user" data-id="' + target.id + '">' + icon('pencil', 16) + ' Modifier l\'utilisateur</button></div>',
            focusSelector: '.modal-footer [data-action="close-modal"]'
        });
    }

    function openUserModal(userId) {
        const editing = userId !== undefined && userId !== null && userId !== '';
        const target = editing ? getUser(userId) : null;
        if (editing && !target) {
            showToast('Utilisateur introuvable.', 'danger');
            return;
        }
        const current = currentUser();
        const roleLocked = Boolean(editing && current && target.id === current.id);
        const title = editing ? (roleLocked ? 'Modifier mon profil' : 'Modifier l\'utilisateur') : 'Nouvel utilisateur';
        const subtitle = editing
            ? (roleLocked ? 'Mettez à jour vos informations personnelles. Votre rôle est verrouillé.' : 'Mettez à jour les informations et le rôle du compte.')
            : 'Créez un compte de démonstration et choisissez son rôle.';
        const roleOptions = optionsHtml(ROLES, editing ? target.role : 'Employé');
        showModal({
            size: 'md',
            header: modalHeader(title, subtitle),
            body: '<div class="modal-body"><form id="user-form" data-form="user-modal" novalidate>' +
                (editing ? '<input type="hidden" name="id" value="' + target.id + '">' : '') +
                '<div data-form-errors></div>' +
                '<div class="form-grid">' +
                '<div class="form-group"><label class="form-label" for="user-prenom">Prénom <span class="req">*</span></label>' +
                '<input type="text" class="input" id="user-prenom" name="prenom" maxlength="255" value="' + esc(editing ? target.prenom : '') + '" placeholder="Ex. : Emma" required></div>' +
                '<div class="form-group"><label class="form-label" for="user-nom">Nom <span class="req">*</span></label>' +
                '<input type="text" class="input" id="user-nom" name="nom" maxlength="255" value="' + esc(editing ? target.nom : '') + '" placeholder="Ex. : Demo" required></div>' +
                '<div class="form-group form-group--full"><label class="form-label" for="user-email">Adresse email <span class="req">*</span></label>' +
                '<div class="input-icon">' + icon('mail', 16) + '<input type="email" class="input" id="user-email" name="email" maxlength="255" value="' + esc(editing ? target.email : '') + '" placeholder="prenom.nom@demo.local" required></div></div>' +
                '<div class="form-group"><label class="form-label" for="user-role">Rôle <span class="req">*</span></label>' +
                '<select class="select" id="user-role" name="role" required' + (roleLocked ? ' disabled' : '') + '>' + roleOptions + '</select>' +
                (roleLocked ? '<p class="form-hint">Vous ne pouvez pas retirer votre propre rôle d\'Administrateur.</p>' : '') + '</div>' +
                '<div class="form-group"><label class="form-label" for="user-departement">Département <span class="muted">(optionnel)</span></label>' +
                '<input type="text" class="input" id="user-departement" name="departement" maxlength="255" value="' + esc(editing ? (target.departement || '') : '') + '" placeholder="Ex. : RH, Comptabilité..."></div>' +
                '</div>' +
                '<div class="note-box mt-16">' + icon('info', 18) + '<div><strong>Démonstration statique :</strong> aucun mot de passe n\'est créé ni vérifié. Les modifications sont enregistrées uniquement dans votre navigateur.</div></div>' +
                '</form></div>',
            footer: '<div class="modal-footer"><button type="button" class="btn btn-secondary" data-action="close-modal">Annuler</button>' +
                '<button type="submit" form="user-form" class="btn btn-primary">' + icon(editing ? 'check' : 'plus', 16) + ' ' + (editing ? 'Enregistrer' : 'Créer l\'utilisateur') + '</button></div>',
            focusSelector: '#user-prenom'
        });
    }

    function equipmentLinkedInterventions(user, equipmentId) {
        return state.interventions.filter(function (item) {
            return item.id_equipement === equipmentId && canViewIntervention(user, item);
        }).slice().sort(sortByDateDesc);
    }

    function getFilteredEquipements() {
        const filters = ui.filters.equipment;
        const query = normalizeText(filters.q);
        return state.equipements.filter(function (item) {
            if (filters.statut && item.statut !== filters.statut) {
                return false;
            }
            if (filters.categorie && item.categorie !== filters.categorie) {
                return false;
            }
            if (!query) {
                return true;
            }
            const assigned = getUser(item.id_utilisateur);
            return [item.nom, item.code_inventaire, item.categorie, item.marque, item.modele, item.numero_serie, item.description, fullName(assigned)].some(function (value) {
                return normalizeText(value).includes(query);
            });
        }).slice().sort(function (a, b) {
            return a.nom.localeCompare(b.nom, 'fr');
        });
    }

    function renderEquipements(user, canManage) {
        const filters = ui.filters.equipment;
        const all = state.equipements;
        const filtered = getFilteredEquipements();
        const heading = pageHeading(
            canManage ? 'Administration' : 'Ressources',
            canManage ? 'Gestion du matériel informatique' : 'Parc informatique',
            canManage ? 'Ajoutez, modifiez et retirez les équipements du parc. L\'affectation à un utilisateur permet de rattacher les demandes.' : 'Consultez l\'inventaire des équipements informatiques et leur statut.',
            canManage ? '<button type="button" class="btn btn-primary" data-action="new-equipment">' + icon('plus', 17) + ' Nouvel équipement</button>' : ''
        );
        const summary = summaryGrid([
            summaryCard('monitor', 'blue', all.length, 'Équipements'),
            summaryCard('check-circle', 'green', all.filter(function (item) { return item.statut === 'En service'; }).length, 'En service'),
            summaryCard('alert-triangle', 'red', all.filter(function (item) { return item.statut === 'En panne'; }).length, 'En panne'),
            summaryCard('wrench', 'amber', all.filter(function (item) { return item.statut === 'En maintenance'; }).length, 'En maintenance')
        ]);
        if (!all.length) {
            return heading + summary + '<div class="card">' + emptyState('monitor', 'Aucun équipement inventorié', 'Le parc informatique est vide pour le moment.', canManage ? '<button type="button" class="btn btn-primary" data-action="new-equipment">' + icon('plus', 16) + ' Ajouter un équipement</button>' : '') + '</div>';
        }
        const filterBar = '<div class="filter-bar">' +
            filterSearchField('equipment', filters.q, 'Nom, code, marque, modèle, numéro de série...') +
            filterSelectField('equipment', 'statut', 'Statut', filters.statut, EQUIPEMENT_STATUTS, 'Tous les statuts') +
            filterSelectField('equipment', 'categorie', 'Catégorie', filters.categorie, EQUIPEMENT_CATEGORIES, 'Toutes les catégories') +
            filterResetButton('equipment') +
            '</div>';
        const rows = filtered.map(function (item) {
            const assigned = getUser(item.id_utilisateur);
            const linked = equipmentLinkedInterventions(user, item.id);
            const tone = categoryTone(item.categorie);
            return '<tr>' +
                '<td><div class="cell-main"><span class="icon-tile icon-tile--sm tone-' + tone + '">' + icon(equipmentIcon(item.categorie), 17) + '</span>' +
                '<div class="cell-stack"><span class="cell-title">' + esc(item.nom) + '</span>' +
                '<span class="cell-sub">' + esc(item.code_inventaire + ' · ' + item.marque + ' ' + item.modele) + '</span></div></div></td>' +
                '<td><span class="category-chip category-chip--' + tone + '">' + icon(equipmentIcon(item.categorie), 12) + ' ' + esc(item.categorie) + '</span></td>' +
                '<td>' + (assigned ? '<div class="cell-main">' + avatarHtml(assigned, 'avatar--xs') + '<span class="cell-title">' + esc(fullName(assigned)) + '</span></div>' : '<span class="unassigned">Non affecté</span>') + '</td>' +
                '<td>' + badgeEquipmentStatus(item.statut) + '</td>' +
                '<td><span class="cell-title">' + linked.length + '</span><span class="cell-sub">visible' + (linked.length > 1 ? 's' : '') + '</span></td>' +
                '<td class="text-end"><div class="row-actions">' +
                '<button type="button" class="btn-icon-sm" data-action="view-equipment" data-id="' + item.id + '" title="Voir la fiche" aria-label="Voir l\'équipement ' + esc(item.nom) + '">' + icon('eye', 16) + '</button>' +
                (canManage ? '<button type="button" class="btn-icon-sm" data-action="edit-equipment" data-id="' + item.id + '" title="Modifier" aria-label="Modifier l\'équipement ' + esc(item.nom) + '">' + icon('pencil', 16) + '</button>' +
                    '<button type="button" class="btn-icon-sm btn-icon-danger" data-action="delete-equipment" data-id="' + item.id + '" title="Retirer du parc" aria-label="Retirer l\'équipement ' + esc(item.nom) + '">' + icon('trash', 16) + '</button>' : '') +
                '</div></td>' +
                '</tr>';
        }).join('');
        const table = '<div class="card"><div class="card-header"><div class="card-header-left"><span class="card-header-icon">' + icon('monitor', 17) + '</span>' +
            '<div><h3 class="card-title">' + (canManage ? 'Inventaire du parc' : 'Équipements du parc') + '</h3><p class="card-subtitle">' + all.length + ' équipement' + (all.length > 1 ? 's' : '') + ' · cliquez sur l\'icône d\'œil pour ouvrir une fiche</p></div></div></div>' +
            '<div class="table-wrap"><table class="table"><thead><tr>' +
            '<th>Équipement</th><th>Catégorie</th><th>Affecté à</th><th>Statut</th><th>Interventions</th><th class="text-end">Actions</th>' +
            '</tr></thead><tbody>' + (rows || tableEmpty(6, 'Aucun équipement ne correspond à vos filtres.')) + '</tbody></table></div></div>';
        return heading + summary + filterBar + filterSummary('equipment', filtered.length, all.length, 'équipement affiché', 'équipements affichés') + table;
    }

    function openEquipmentDetailModal(equipmentId) {
        const equipement = getEquipement(equipmentId);
        if (!equipement) {
            showToast('Équipement introuvable.', 'danger');
            return;
        }
        const viewer = currentUser();
        const admin = isAdmin(viewer);
        const assigned = getUser(equipement.id_utilisateur);
        const linked = equipmentLinkedInterventions(viewer, equipement.id);
        const tone = categoryTone(equipement.categorie);
        const infoItem = function (label, value, muted) {
            return '<div class="info-item"><span class="info-label">' + esc(label) + '</span>' +
                (muted ? '<span class="info-value info-value--muted">' + esc(value) + '</span>' : '<span class="info-value">' + esc(value) + '</span>') + '</div>';
        };
        const body = '<div class="modal-body">' +
            '<div class="equipment-modal-head">' +
            '<span class="icon-tile icon-tile--lg tone-' + tone + '">' + icon(equipmentIcon(equipement.categorie), 24) + '</span>' +
            '<div><h3 class="equipment-modal-title">' + esc(equipement.nom) + '</h3>' +
            '<div class="equipment-modal-sub"><span class="category-chip category-chip--' + tone + '">' + icon(equipmentIcon(equipement.categorie), 12) + ' ' + esc(equipement.categorie) + '</span>' +
            badgeEquipmentStatus(equipement.statut) + '<span>' + icon('box', 13) + ' ' + esc(equipement.code_inventaire) + '</span></div></div></div>' +
            (equipement.description ? '<p class="modal-description">' + esc(equipement.description) + '</p>' : '') +
            '<div class="info-grid">' +
            infoItem('Marque', equipement.marque || 'Non renseignée', !equipement.marque) +
            infoItem('Modèle', equipement.modele || 'Non renseigné', !equipement.modele) +
            infoItem('Numéro de série', equipement.numero_serie || 'Non renseigné', !equipement.numero_serie) +
            infoItem('Date d\'acquisition', equipement.date_acquisition ? formatDateOnly(equipement.date_acquisition) : 'Non renseignée', !equipement.date_acquisition) +
            '<div class="info-item"><span class="info-label">Utilisateur affecté</span>' +
            (assigned ? '<div class="cell-main">' + avatarHtml(assigned, 'avatar--sm') + '<div class="cell-stack"><span class="cell-title">' + esc(fullName(assigned)) + '</span><span class="cell-sub">' + esc(assigned.role) + '</span></div></div>'
                : '<span class="info-value info-value--muted">Non affecté</span>') + '</div>' +
            '</div>' +
            '<h4 class="modal-section-title">Interventions liées (' + linked.length + ')</h4>' +
            (linked.length
                ? '<ul class="linked-list">' + linked.map(function (item) {
                    return '<li class="linked-item"><a href="#/interventions/' + item.id + '"><span>#' + item.id + ' · ' + esc(item.titre) + '</span><span class="nowrap">' + badgeStatus(item.statut) + '</span></a></li>';
                }).join('') + '</ul>'
                : '<p class="detail-action-note">Aucune intervention liée à cet équipement n\'est visible avec vos droits actuels.</p>') +
            '</div>';
        showModal({
            size: 'lg',
            header: modalHeader('Fiche équipement', 'Détails et historique des interventions liées'),
            body: body,
            footer: '<div class="modal-footer"><button type="button" class="btn btn-secondary" data-action="close-modal">Fermer</button>' +
                (admin ? '<button type="button" class="btn btn-primary" data-action="edit-equipment" data-id="' + equipement.id + '">' + icon('pencil', 16) + ' Modifier l\'équipement</button>' : '') + '</div>',
            focusSelector: '.modal-footer [data-action="close-modal"]'
        });
    }

    function openEquipmentModal(equipmentId) {
        if (!isAdmin(currentUser())) {
            showToast('Action réservée aux administrateurs.', 'danger');
            return;
        }
        const editing = equipmentId !== undefined && equipmentId !== null && equipmentId !== '';
        const equipement = editing ? getEquipement(equipmentId) : null;
        if (editing && !equipement) {
            showToast('Équipement introuvable.', 'danger');
            return;
        }
        const users = state.users.slice().sort(function (a, b) { return fullName(a).localeCompare(fullName(b), 'fr'); });
        const userOptions = '<option value="">Non affecté</option>' + optionsHtml(users.map(function (item) {
            return [item.id, fullName(item) + ' — ' + item.role];
        }), editing ? equipement.id_utilisateur : '');
        const categoryOptions = optionsHtml(EQUIPEMENT_CATEGORIES, editing ? equipement.categorie : 'Ordinateur portable');
        const statusOptions = optionsHtml(EQUIPEMENT_STATUTS, editing ? equipement.statut : 'En service');
        const dateValue = editing && equipement.date_acquisition ? String(equipement.date_acquisition).slice(0, 10) : '';
        showModal({
            size: 'lg',
            header: modalHeader(editing ? 'Modifier l\'équipement' : 'Nouvel équipement', editing ? 'Mettez à jour la fiche et l\'affectation de l\'équipement.' : 'Ajouter un équipement au parc informatique.'),
            body: '<div class="modal-body"><form id="equipment-form" data-form="equipment-modal" novalidate>' +
                (editing ? '<input type="hidden" name="id" value="' + equipement.id + '">' : '') +
                '<div data-form-errors></div>' +
                '<div class="form-grid">' +
                '<div class="form-group form-group--full"><label class="form-label" for="equipment-nom">Nom de l\'équipement <span class="req">*</span></label>' +
                '<input type="text" class="input" id="equipment-nom" name="nom" maxlength="255" value="' + esc(editing ? equipement.nom : '') + '" placeholder="Ex. : Imprimante HP — Couloir RH" required></div>' +
                '<div class="form-group"><label class="form-label" for="equipment-categorie">Catégorie <span class="req">*</span></label>' +
                '<select class="select" id="equipment-categorie" name="categorie" required>' + categoryOptions + '</select></div>' +
                '<div class="form-group"><label class="form-label" for="equipment-statut">Statut <span class="req">*</span></label>' +
                '<select class="select" id="equipment-statut" name="statut" required>' + statusOptions + '</select></div>' +
                '<div class="form-group"><label class="form-label" for="equipment-code">Code d\'inventaire <span class="req">*</span></label>' +
                '<input type="text" class="input" id="equipment-code" name="code_inventaire" maxlength="255" value="' + esc(editing ? equipement.code_inventaire : '') + '" placeholder="Ex. : IMP-004" required></div>' +
                '<div class="form-group"><label class="form-label" for="equipment-marque">Marque <span class="req">*</span></label>' +
                '<input type="text" class="input" id="equipment-marque" name="marque" maxlength="255" value="' + esc(editing ? equipement.marque : '') + '" placeholder="Ex. : HP" required></div>' +
                '<div class="form-group"><label class="form-label" for="equipment-modele">Modèle <span class="req">*</span></label>' +
                '<input type="text" class="input" id="equipment-modele" name="modele" maxlength="255" value="' + esc(editing ? equipement.modele : '') + '" placeholder="Ex. : LaserJet Pro M404n" required></div>' +
                '<div class="form-group"><label class="form-label" for="equipment-serie">Numéro de série <span class="muted">(optionnel)</span></label>' +
                '<input type="text" class="input" id="equipment-serie" name="numero_serie" maxlength="255" value="' + esc(editing ? (equipement.numero_serie || '') : '') + '" placeholder="Ex. : HP-LJ404-TN-004"></div>' +
                '<div class="form-group"><label class="form-label" for="equipment-date">Date d\'acquisition <span class="muted">(optionnel)</span></label>' +
                '<input type="date" class="input" id="equipment-date" name="date_acquisition" value="' + esc(dateValue) + '"></div>' +
                '<div class="form-group"><label class="form-label" for="equipment-utilisateur">Utilisateur affecté <span class="muted">(optionnel)</span></label>' +
                '<select class="select" id="equipment-utilisateur" name="id_utilisateur">' + userOptions + '</select></div>' +
                '<div class="form-group form-group--full"><label class="form-label" for="equipment-description">Description <span class="muted">(optionnel)</span></label>' +
                '<textarea class="textarea" id="equipment-description" name="description" rows="3" placeholder="Localisation, usage ou particularités de l\'équipement...">' + esc(editing ? (equipement.description || '') : '') + '</textarea></div>' +
                '</div>' +
                '<div class="note-box mt-16">' + icon('info', 18) + '<div><strong>Suppression :</strong> un équipement lié à une ou plusieurs interventions ne peut pas être retiré du parc.</div></div>' +
                '</form></div>',
            footer: '<div class="modal-footer"><button type="button" class="btn btn-secondary" data-action="close-modal">Annuler</button>' +
                '<button type="submit" form="equipment-form" class="btn btn-primary">' + icon(editing ? 'check' : 'plus', 16) + ' ' + (editing ? 'Enregistrer' : 'Ajouter au parc') + '</button></div>',
            focusSelector: '#equipment-nom'
        });
    }

    function fieldValue(form, name) {
        const field = form.elements[name];
        if (!field) {
            return '';
        }
        if (typeof field.value === 'string') {
            return field.value.trim();
        }
        if (field.length) {
            return '';
        }
        return '';
    }

    function validateEmail(value) {
        return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value);
    }

    function setFormErrors(form, errors, focusFirst = true) {
        const box = form.querySelector('[data-form-errors]');
        const entries = Array.isArray(errors)
            ? errors.map(function (message) { return ['', message]; })
            : (errors ? Object.keys(errors).map(function (key) { return [key, errors[key]]; }) : []);
        Array.from(form.querySelectorAll('.is-invalid')).forEach(function (element) {
            element.classList.remove('is-invalid');
            element.removeAttribute('aria-invalid');
        });
        if (box) {
            box.innerHTML = entries.length
                ? '<div class="alert alert--danger form-error-summary" role="alert">' + icon('alert-circle', 18) +
                  '<div><strong>Veuillez corriger ' + (entries.length > 1 ? 'les erreurs suivantes' : 'l\'erreur suivante') + ' :</strong><ul>' +
                  entries.map(function (entry) { return '<li>' + esc(entry[1]) + '</li>'; }).join('') + '</ul></div></div>'
                : '';
        }
        entries.forEach(function (entry) {
            if (!entry[0]) {
                return;
            }
            const field = form.elements[entry[0]];
            if (!field) {
                return;
            }
            const mark = function (element) {
                if (element && element.classList) {
                    element.classList.add('is-invalid');
                    element.setAttribute('aria-invalid', 'true');
                }
            };
            if (field.nodeType === 1) {
                mark(field);
            } else if (typeof field.length === 'number') {
                Array.from(field).forEach(mark);
            }
        });
        if (focusFirst) {
            const first = form.querySelector('.is-invalid');
            if (first && typeof first.focus === 'function') {
                first.focus({ preventScroll: false });
            }
        }
    }

    function setInterventionStatus(intervention, nextStatus) {
        intervention.statut = nextStatus;
        if (nextStatus === 'Terminée') {
            intervention.date_resolution = intervention.date_resolution || new Date().toISOString();
        } else {
            intervention.date_resolution = null;
        }
    }

    function requestStatusAdvance(interventionId) {
        const user = currentUser();
        const intervention = getIntervention(interventionId);
        if (!intervention) {
            showToast('Intervention introuvable.', 'danger');
            return;
        }
        if (!canManageIntervention(user, intervention)) {
            showToast('Vous n\'êtes pas autorisé à modifier le statut de cette intervention.', 'danger');
            return;
        }
        const next = nextStatusFor(intervention.statut);
        if (!next) {
            showToast('Cette intervention est déjà terminée.', 'info');
            return;
        }
        const proceed = function () {
            setInterventionStatus(intervention, next);
            saveState();
            showToast('Intervention #' + intervention.id + ' passée au statut « ' + next + ' ».', 'success');
            refreshRoute();
        };
        if (next === 'Terminée') {
            openConfirm({
                title: 'Marquer l\'intervention comme terminée ?',
                body: '<p class="confirm-text">L\'intervention <strong>#' + intervention.id + ' — ' + esc(intervention.titre) + '</strong> passera au statut <strong>Terminée</strong> et la date de résolution sera enregistrée.</p>',
                confirmLabel: 'Marquer terminée',
                onConfirm: proceed
            });
            return;
        }
        proceed();
    }

    function openInterventionModal(interventionId) {
        const target = getIntervention(interventionId);
        if (!target) {
            showToast('Intervention introuvable.', 'danger');
            return;
        }
        const user = currentUser();
        if (!canManageIntervention(user, target)) {
            showToast('Vous n\'êtes pas autorisé à modifier cette intervention.', 'danger');
            return;
        }
        const admin = isAdmin(user);
        const equipements = state.equipements.slice().sort(function (a, b) { return a.nom.localeCompare(b.nom, 'fr'); });
        const equipmentOptions = '<option value="">Aucun équipement concerné</option>' + optionsHtml(equipements.map(function (item) {
            return [item.id, item.nom + ' (' + item.code_inventaire + ')'];
        }), target.id_equipement != null ? target.id_equipement : '');
        const priorityOptions = optionsHtml(PRIORITES, target.priorite);
        const allowedStatuses = [target.statut].concat(TRANSITIONS[target.statut] || []);
        const statusOptions = optionsHtml(allowedStatuses, target.statut);
        const techniciens = state.users.filter(function (item) { return item.role === 'Technicien'; })
            .slice().sort(function (a, b) { return fullName(a).localeCompare(fullName(b), 'fr'); });
        const technicianField = admin
            ? '<div class="form-group"><label class="form-label" for="intervention-technicien">Technicien affecté <span class="muted">(optionnel)</span></label>' +
              '<select class="select" id="intervention-technicien" name="id_technicien">' +
              '<option value="">Non affecté</option>' + optionsHtml(techniciens.map(function (item) { return [item.id, fullName(item)]; }), target.id_technicien != null ? target.id_technicien : '') +
              '</select></div>'
            : '';
        showModal({
            size: 'lg',
            header: modalHeader('Modifier l\'intervention #' + target.id, 'Mettez à jour les informations, l\'affectation et le statut de la demande.'),
            body: '<div class="modal-body"><form id="intervention-form" data-form="edit-intervention" novalidate>' +
                '<input type="hidden" name="id" value="' + target.id + '">' +
                '<div data-form-errors></div>' +
                '<div class="form-grid">' +
                '<div class="form-group form-group--full"><label class="form-label" for="intervention-titre">Titre de l\'intervention <span class="req">*</span></label>' +
                '<input type="text" class="input" id="intervention-titre" name="titre" maxlength="255" value="' + esc(target.titre) + '" required></div>' +
                '<div class="form-group form-group--full"><label class="form-label" for="intervention-description">Description <span class="req">*</span></label>' +
                '<textarea class="textarea" id="intervention-description" name="description" rows="4" required>' + esc(target.description) + '</textarea></div>' +
                '<div class="form-group"><label class="form-label" for="intervention-priorite">Priorité <span class="req">*</span></label>' +
                '<select class="select" id="intervention-priorite" name="priorite" required>' + priorityOptions + '</select></div>' +
                '<div class="form-group"><label class="form-label" for="intervention-statut">Statut <span class="req">*</span></label>' +
                '<select class="select" id="intervention-statut" name="statut" required>' + statusOptions + '</select>' +
                '<p class="form-hint">Workflow : En attente → En cours → Terminée. Une seule étape peut être franchie à la fois.</p></div>' +
                '<div class="form-group' + (admin ? '' : ' form-group--full') + '"><label class="form-label" for="intervention-equipement">Équipement concerné <span class="muted">(optionnel)</span></label>' +
                '<select class="select" id="intervention-equipement" name="id_equipement">' + equipmentOptions + '</select></div>' +
                technicianField +
                '</div>' +
                '<div class="note-box mt-16">' + icon('info', 18) + '<div><strong>Bon à savoir :</strong> la date de résolution est enregistrée automatiquement lorsque le statut passe à « Terminée » et réinitialisée sinon.</div></div>' +
                '</form></div>',
            footer: '<div class="modal-footer"><button type="button" class="btn btn-secondary" data-action="close-modal">Annuler</button>' +
                '<button type="submit" form="intervention-form" class="btn btn-primary">' + icon('check', 16) + ' Enregistrer les modifications</button></div>',
            focusSelector: '#intervention-titre'
        });
    }

    function navigateHash(hash) {
        if (window.location.hash === hash) {
            renderRoute();
            return;
        }
        window.location.hash = hash;
    }

    function captureFocusSnapshot() {
        const root = document.getElementById('app');
        const active = document.activeElement;
        if (!root || !active || !root.contains(active) || !active.id) {
            return null;
        }
        const snapshot = { id: active.id };
        if (typeof active.selectionStart === 'number' && typeof active.selectionEnd === 'number') {
            snapshot.start = active.selectionStart;
            snapshot.end = active.selectionEnd;
        }
        return snapshot;
    }

    function restoreFocusSnapshot(snapshot) {
        if (!snapshot || !snapshot.id) {
            return;
        }
        const element = document.getElementById(snapshot.id);
        if (!element || typeof element.focus !== 'function') {
            return;
        }
        element.focus({ preventScroll: true });
        if (snapshot.start != null && typeof element.setSelectionRange === 'function') {
            try {
                element.setSelectionRange(snapshot.start, snapshot.end);
            } catch (error) {
                return;
            }
        }
    }

    function refreshRoute(options = {}) {
        const focusSnapshot = options.focusSnapshot !== undefined ? options.focusSnapshot : captureFocusSnapshot();
        const scrollY = options.scrollY !== undefined ? options.scrollY : window.scrollY;
        renderRoute({ skipMainFocus: true, focusSnapshot: focusSnapshot, scrollY: scrollY });
    }

    function requireAdminAction() {
        if (!isAdmin(currentUser())) {
            showToast('Action réservée aux administrateurs.', 'danger');
            return false;
        }
        return true;
    }

    function loginAs(user) {
        state.currentUserId = user.id;
        saveState();
        closeSidebar();
        showToast('Connexion réussie : ' + fullName(user) + '.', 'success');
        navigateHash(homeFor(user));
    }

    function requestLogout() {
        state.currentUserId = null;
        saveState();
        ui.filters = defaultFilters();
        closeSidebar();
        closeModal();
        showToast('Vous avez été déconnecté.', 'info');
        navigateHash('#/login');
    }

    function requestResetDemo() {
        openConfirm({
            title: 'Réinitialiser la démonstration ?',
            tone: 'danger',
            body: '<p class="confirm-text">Toutes les modifications enregistrées dans ce navigateur seront remplacées par les <strong>données de démonstration initiales</strong>. Vous serez ensuite déconnecté.</p>',
            confirmLabel: 'Réinitialiser la démo',
            onConfirm: function () {
                state = seedState();
                saveState();
                ui.filters = defaultFilters();
                ui.lastPathKey = null;
                closeSidebar();
                showToast('Les données de démonstration ont été réinitialisées.', 'success');
                navigateHash('#/login');
            }
        });
    }

    function clearScopeFilters(scope) {
        const defaults = defaultFilters();
        if (!defaults[scope]) {
            return;
        }
        ui.filters[scope] = defaults[scope];
        if (scope === 'kb' && parseHash().path === '/base-connaissances') {
            const cleanHash = '#/base-connaissances';
            if (window.location.hash !== cleanHash) {
                history.replaceState(null, '', cleanHash);
            }
        }
        refreshRoute();
    }

    function setKbCategory(category) {
        const value = category || 'Toutes';
        ui.filters.kb.category = value;
        const base = '#/base-connaissances';
        const nextHash = value !== 'Toutes' ? base + '?category=' + encodeURIComponent(value) : base;
        if (window.location.hash !== nextHash) {
            history.replaceState(null, '', nextHash);
        }
        refreshRoute();
        const activePill = document.querySelector('.category-pill.is-active');
        if (activePill) {
            activePill.focus({ preventScroll: true });
        }
    }

    function handleAction(element, event) {
        const action = element.dataset.action;
        if (!action) {
            return;
        }
        event.preventDefault();
        switch (action) {
            case 'quick-login': {
                const user = getUser(Number(element.dataset.id));
                if (!user) {
                    showToast('Profil de démonstration introuvable.', 'danger');
                    return;
                }
                loginAs(user);
                return;
            }
            case 'toggle-password': {
                const wrap = element.closest('.password-wrap');
                const input = wrap ? wrap.querySelector('input') : null;
                if (!input) {
                    return;
                }
                const show = input.type === 'password';
                input.type = show ? 'text' : 'password';
                element.setAttribute('aria-label', show ? 'Masquer le mot de passe' : 'Afficher le mot de passe');
                element.setAttribute('aria-pressed', show ? 'true' : 'false');
                input.focus();
                return;
            }
            case 'open-sidebar':
                openSidebar();
                return;
            case 'close-sidebar':
                closeSidebar();
                return;
            case 'logout':
                requestLogout();
                return;
            case 'reset-demo':
                requestResetDemo();
                return;
            case 'close-modal':
                closeModal();
                return;
            case 'confirm-modal-ok':
                runConfirm();
                return;
            case 'clear-filters':
                clearScopeFilters(element.dataset.scope);
                return;
            case 'kb-category':
                setKbCategory(element.dataset.category);
                return;
            case 'new-user':
                if (!requireAdminAction()) return;
                openUserModal();
                return;
            case 'view-user':
                if (!requireAdminAction()) return;
                openUserDetailModal(Number(element.dataset.id));
                return;
            case 'edit-user':
                if (!requireAdminAction()) return;
                openUserModal(Number(element.dataset.id));
                return;
            case 'delete-user': {
                if (!requireAdminAction()) return;
                const target = getUser(Number(element.dataset.id));
                if (!target) {
                    showToast('Utilisateur introuvable.', 'danger');
                    return;
                }
                const current = currentUser();
                if (current && current.id === target.id) {
                    showToast('Vous ne pouvez pas supprimer votre propre compte.', 'danger');
                    return;
                }
                const deps = userResourceCounts(target.id);
                const summary = userDependencySummary(deps);
                if (summary) {
                    showBlockedModal('Suppression impossible', 'Impossible de supprimer <strong>' + esc(fullName(target)) + '</strong> : le compte est encore référencé par ' + esc(summary) + '.');
                    return;
                }
                openConfirm({
                    title: 'Supprimer l\'utilisateur ?',
                    tone: 'danger',
                    body: '<p class="confirm-text">Le compte de <strong>' + esc(fullName(target)) + '</strong> (' + esc(target.email) + ') sera définitivement supprimé.</p>',
                    confirmLabel: 'Supprimer l\'utilisateur',
                    onConfirm: function () {
                        state.users = state.users.filter(function (item) { return item.id !== target.id; });
                        saveState();
                        showToast('L\'utilisateur « ' + fullName(target) + ' » a été supprimé.', 'success');
                        refreshRoute();
                    }
                });
                return;
            }
            case 'new-equipment':
                if (!requireAdminAction()) return;
                openEquipmentModal();
                return;
            case 'view-equipment':
                openEquipmentDetailModal(Number(element.dataset.id));
                return;
            case 'edit-equipment':
                if (!requireAdminAction()) return;
                openEquipmentModal(Number(element.dataset.id));
                return;
            case 'delete-equipment': {
                if (!requireAdminAction()) return;
                const target = getEquipement(Number(element.dataset.id));
                if (!target) {
                    showToast('Équipement introuvable.', 'danger');
                    return;
                }
                const linked = state.interventions.filter(function (item) { return item.id_equipement === target.id; });
                if (linked.length) {
                    showBlockedModal('Suppression impossible', 'Impossible de retirer <strong>' + esc(target.nom) + '</strong> du parc : l\'équipement est encore lié à <strong>' + linked.length + ' intervention' + (linked.length > 1 ? 's' : '') + '</strong>.');
                    return;
                }
                openConfirm({
                    title: 'Retirer l\'équipement du parc ?',
                    tone: 'danger',
                    body: '<p class="confirm-text">L\'équipement <strong>' + esc(target.nom) + '</strong> (' + esc(target.code_inventaire) + ') sera définitivement retiré de l\'inventaire.</p>',
                    confirmLabel: 'Retirer du parc',
                    onConfirm: function () {
                        state.equipements = state.equipements.filter(function (item) { return item.id !== target.id; });
                        saveState();
                        showToast('L\'équipement « ' + target.nom + ' » a été retiré du parc.', 'success');
                        refreshRoute();
                    }
                });
                return;
            }
            case 'new-article':
                if (!requireAdminAction()) return;
                openArticleModal();
                return;
            case 'edit-article':
                if (!requireAdminAction()) return;
                openArticleModal(Number(element.dataset.id));
                return;
            case 'delete-article': {
                if (!requireAdminAction()) return;
                const target = getArticle(Number(element.dataset.id));
                if (!target) {
                    showToast('Article introuvable.', 'danger');
                    return;
                }
                openConfirm({
                    title: 'Supprimer l\'article ?',
                    tone: 'danger',
                    body: '<p class="confirm-text">L\'article <strong>« ' + esc(target.titre) + ' »</strong> sera définitivement supprimé de la base de connaissances.</p>',
                    confirmLabel: 'Supprimer l\'article',
                    onConfirm: function () {
                        state.articles = state.articles.filter(function (item) { return item.id !== target.id; });
                        saveState();
                        showToast('L\'article a été supprimé de la base de connaissances.', 'success');
                        if (parseHash().path === '/base-connaissances/' + target.id) {
                            navigateHash('#/base-connaissances');
                        } else {
                            refreshRoute();
                        }
                    }
                });
                return;
            }
            case 'edit-intervention':
                openInterventionModal(Number(element.dataset.id));
                return;
            case 'advance-status':
                requestStatusAdvance(Number(element.dataset.id));
                return;
            case 'delete-intervention': {
                if (!requireAdminAction()) return;
                const target = getIntervention(Number(element.dataset.id));
                if (!target) {
                    showToast('Intervention introuvable.', 'danger');
                    return;
                }
                openConfirm({
                    title: 'Supprimer l\'intervention ?',
                    tone: 'danger',
                    body: '<p class="confirm-text">L\'intervention <strong>#' + target.id + ' — ' + esc(target.titre) + '</strong> ainsi que ses comptes rendus techniques seront définitivement supprimés.</p>',
                    confirmLabel: 'Supprimer l\'intervention',
                    onConfirm: function () {
                        state.interventions = state.interventions.filter(function (item) { return item.id !== target.id; });
                        state.actions = state.actions.filter(function (item) { return item.id_intervention !== target.id; });
                        saveState();
                        showToast('L\'intervention #' + target.id + ' a été supprimée.', 'success');
                        navigateHash('#/admin/supervision');
                    }
                });
                return;
            }
            default:
                return;
        }
    }

    /* ----------------------------------------------------------------------
       Routing, forms and interactions
       ---------------------------------------------------------------------- */

    function replaceHashSilently(hash) {
        if (window.location.hash === hash) {
            return;
        }
        try {
            history.replaceState(null, '', hash);
        } catch (error) {
            /* The demo still works if the browser refuses to rewrite the URL. */
        }
    }

    function safeDecode(value) {
        try {
            return decodeURIComponent(String(value).replace(/\+/g, ' '));
        } catch (error) {
            return String(value);
        }
    }

    function parseHash() {
        const raw = String(window.location.hash || '').replace(/^#/, '');
        const queryIndex = raw.indexOf('?');
        let path = queryIndex >= 0 ? raw.slice(0, queryIndex) : raw;
        const queryString = queryIndex >= 0 ? raw.slice(queryIndex + 1) : '';
        const query = {};
        if (queryString) {
            queryString.split('&').forEach(function (part) {
                if (!part) {
                    return;
                }
                const equals = part.indexOf('=');
                const key = safeDecode(equals >= 0 ? part.slice(0, equals) : part);
                const value = safeDecode(equals >= 0 ? part.slice(equals + 1) : '');
                if (key) {
                    query[key] = value;
                }
            });
        }
        path = path.replace(/\/+$/, '');
        if (!path) {
            path = '/';
        }
        if (path.charAt(0) !== '/') {
            path = '/' + path;
        }
        return { path: path, query: query };
    }

    function finalizeRender(context) {
        const options = context.options || {};
        const main = document.getElementById('main-content');
        if (options.focusSnapshot) {
            restoreFocusSnapshot(options.focusSnapshot);
        }
        if (context.routeChanged) {
            window.scrollTo(0, 0);
            if (!options.skipMainFocus && main && typeof main.focus === 'function') {
                main.focus({ preventScroll: true });
            }
            return;
        }
        if (typeof options.scrollY === 'number') {
            window.scrollTo(0, options.scrollY);
        }
        if (main) {
            main.classList.remove('page-anim');
        }
    }

    function renderRoute(options = {}) {
        const root = document.getElementById('app');
        if (!root) {
            return;
        }
        const route = parseHash();
        let path = route.path;
        const previousKey = ui.lastPathKey;
        const user = currentUser();
        destroyCharts();

        if (!user) {
            if (path !== '/login') {
                replaceHashSilently('#/login');
                path = '/login';
            }
            const loginChanged = previousKey !== '/login';
            if (loginChanged) {
                closeModal();
                closeSidebar();
            }
            ui.lastPathKey = '/login';
            root.innerHTML = renderLogin();
            document.title = 'Connexion — COFAT Support IT (démo)';
            finalizeRender({ routeChanged: loginChanged, options: options });
            return;
        }

        if (path === '/' || path === '/login') {
            const home = homeFor(user);
            replaceHashSilently(home);
            path = home.replace(/^#/, '');
        }

        if (path === '/base-connaissances') {
            const rawCategory = route.query && route.query.category ? String(route.query.category) : '';
            ui.filters.kb.category = rawCategory && (rawCategory === 'Toutes' || KB_CATEGORIES.indexOf(rawCategory) >= 0)
                ? rawCategory
                : 'Toutes';
        }

        let content = '';
        let meta = { title: 'Portail', subtitle: '' };
        let activePath = path;
        let afterRender = null;
        let forbidden = '';

        if (path === '/admin/dashboard') {
            activePath = '/admin/dashboard';
            meta = { title: 'Tableau de bord', subtitle: 'Pilotage · Administrateur' };
            if (!isAdmin(user)) {
                forbidden = 'Le tableau de bord administrateur est réservé aux comptes Administrateur.';
            } else {
                content = renderAdminDashboard();
                afterRender = mountAdminDashboardCharts;
            }
        } else if (path === '/admin/supervision') {
            activePath = '/admin/supervision';
            meta = { title: 'Supervision des interventions', subtitle: 'Pilotage · Administrateur' };
            if (!isAdmin(user)) {
                forbidden = 'La supervision des interventions est réservée aux administrateurs.';
            } else {
                content = renderSupervision(user);
            }
        } else if (path === '/admin/utilisateurs') {
            activePath = '/admin/utilisateurs';
            meta = { title: 'Gestion des utilisateurs', subtitle: 'Administration · Comptes et rôles' };
            if (!isAdmin(user)) {
                forbidden = 'La gestion des utilisateurs est réservée aux administrateurs.';
            } else {
                content = renderUsers(user);
            }
        } else if (path === '/admin/equipements') {
            activePath = '/admin/equipements';
            meta = { title: 'Gestion du matériel informatique', subtitle: 'Administration · Parc et équipements' };
            if (!isAdmin(user)) {
                forbidden = 'La gestion du matériel informatique est réservée aux administrateurs.';
            } else {
                content = renderEquipements(user, true);
            }
        } else if (path === '/equipements') {
            activePath = '/equipements';
            meta = { title: 'Parc informatique', subtitle: 'Consultation des équipements' };
            content = renderEquipements(user, false);
        } else if (path === '/technicien/dashboard') {
            activePath = '/technicien/dashboard';
            meta = { title: 'Tableau de bord', subtitle: 'Espace technicien' };
            if (!isTechnician(user)) {
                forbidden = 'Le tableau de bord technicien est réservé aux techniciens.';
            } else {
                content = renderTechDashboard(user);
            }
        } else if (path === '/technicien/interventions') {
            activePath = '/technicien/interventions';
            meta = { title: 'Mes interventions', subtitle: 'Gestion des interventions attribuées' };
            if (!isTechnician(user)) {
                forbidden = 'La gestion des interventions attribuées est réservée aux techniciens.';
            } else {
                content = renderTechInterventions(user);
            }
        } else if (path === '/employe/dashboard') {
            activePath = '/employe/dashboard';
            meta = { title: 'Tableau de bord', subtitle: 'Espace employé' };
            if (user.role !== 'Employé') {
                forbidden = 'Le tableau de bord employé est réservé aux comptes Employé.';
            } else {
                content = renderEmployeeDashboard(user);
            }
        } else if (path === '/mes-demandes') {
            activePath = '/mes-demandes';
            meta = { title: 'Mes demandes', subtitle: 'Suivi de mes demandes d\'intervention' };
            content = renderMyRequests(user);
        } else if (path === '/nouvelle-demande') {
            activePath = '/nouvelle-demande';
            meta = { title: 'Nouvelle demande d\'intervention', subtitle: 'Signaler un incident informatique' };
            content = renderNewRequest(user);
        } else if (path === '/base-connaissances') {
            activePath = '/base-connaissances';
            meta = { title: 'Base de connaissances', subtitle: 'Solutions, procédures et bonnes pratiques' };
            content = renderKb(user);
        } else {
            const interventionMatch = /^\/interventions\/(\d+)$/.exec(path);
            const articleMatch = /^\/base-connaissances\/(\d+)$/.exec(path);
            if (interventionMatch) {
                activePath = isAdmin(user) ? '/admin/supervision' : isTechnician(user) ? '/technicien/interventions' : '/mes-demandes';
                meta = { title: 'Détail de l\'intervention', subtitle: 'Suivi et comptes rendus techniques' };
                content = renderInterventionDetail(user, Number(interventionMatch[1]));
            } else if (articleMatch) {
                activePath = '/base-connaissances';
                meta = { title: 'Article de la base de connaissances', subtitle: 'Base de connaissances' };
                content = renderArticleDetail(user, Number(articleMatch[1]));
            } else {
                activePath = '';
                meta = { title: 'Page introuvable', subtitle: 'Itinéraire inconnu' };
                content = '<div class="card">' + emptyState('search', 'Page introuvable', 'Cette page n\'existe pas dans la démonstration.', '<a class="btn btn-primary" href="' + homeFor(user) + '">Retour à mon espace</a>') + '</div>';
            }
        }

        if (forbidden) {
            meta = { title: 'Accès refusé', subtitle: 'Autorisations insuffisantes' };
            content = renderForbidden(forbidden);
        }

        const routeChanged = previousKey !== path;
        if (routeChanged) {
            closeModal();
            closeSidebar();
        }
        ui.lastPathKey = path;
        root.innerHTML = renderShell(user, activePath, content, meta);
        document.title = meta.title + ' — COFAT Support IT (démo)';
        if (afterRender) {
            afterRender();
        }
        finalizeRender({ routeChanged: routeChanged, options: options });
    }

    function handleLoginForm(form) {
        const email = fieldValue(form, 'email');
        const errors = {};
        let account = null;
        if (!email) {
            errors.email = 'Veuillez saisir une adresse email de démonstration.';
        } else if (!validateEmail(email)) {
            errors.email = 'Le format de l\'adresse email est invalide.';
        } else {
            account = state.users.find(function (item) {
                return normalizeText(item.email) === normalizeText(email);
            }) || null;
            if (!account) {
                errors.email = 'Aucun compte de démonstration ne correspond à cette adresse. Exemple : admin@demo.local.';
            }
        }
        if (Object.keys(errors).length) {
            setFormErrors(form, errors);
            return;
        }
        loginAs(account);
    }

    function handleCreateInterventionForm(form) {
        const user = currentUser();
        if (!user) {
            return;
        }
        const titre = fieldValue(form, 'titre');
        const description = fieldValue(form, 'description');
        const priorite = fieldValue(form, 'priorite');
        const equipementValue = fieldValue(form, 'id_equipement');
        const technicienValue = isAdmin(user) ? fieldValue(form, 'id_technicien') : '';
        const errors = {};

        if (!titre) {
            errors.titre = 'Le titre de la demande est obligatoire.';
        } else if (titre.length < 5) {
            errors.titre = 'Le titre doit contenir au moins 5 caractères.';
        }
        if (!description) {
            errors.description = 'La description détaillée est obligatoire.';
        } else if (description.length < 10) {
            errors.description = 'Décrivez le problème en au moins 10 caractères.';
        }
        if (PRIORITES.indexOf(priorite) < 0) {
            errors.priorite = 'Veuillez choisir une priorité.';
        }

        let idEquipement = null;
        if (equipementValue) {
            const equipement = getEquipement(equipementValue);
            const available = isAdmin(user)
                ? state.equipements
                : state.equipements.filter(function (item) { return item.id_utilisateur === user.id; });
            if (!equipement || !available.some(function (item) { return item.id === equipement.id; })) {
                errors.id_equipement = 'L\'équipement sélectionné n\'est pas disponible pour ce compte.';
            } else {
                idEquipement = equipement.id;
            }
        }

        let idTechnicien = null;
        if (isAdmin(user) && technicienValue) {
            const technicien = getUser(technicienValue);
            if (!technicien || technicien.role !== 'Technicien') {
                errors.id_technicien = 'Le technicien sélectionné est invalide.';
            } else {
                idTechnicien = technicien.id;
            }
        }

        if (Object.keys(errors).length) {
            setFormErrors(form, errors);
            return;
        }

        const intervention = {
            id: nextId(state.interventions),
            titre: titre,
            description: description,
            priorite: priorite,
            statut: 'En attente',
            date_creation: new Date().toISOString(),
            date_resolution: null,
            id_demandeur: user.id,
            id_technicien: idTechnicien,
            id_equipement: idEquipement
        };
        state.interventions.push(intervention);
        saveState();
        showToast('La demande #' + intervention.id + ' a été enregistrée au statut « En attente ».', 'success');
        navigateHash('#/interventions/' + intervention.id);
    }

    function handleEditInterventionForm(form) {
        const user = currentUser();
        const intervention = getIntervention(fieldValue(form, 'id'));
        if (!user) {
            return;
        }
        if (!intervention) {
            showToast('Intervention introuvable.', 'danger');
            closeModal();
            return;
        }
        if (!canManageIntervention(user, intervention)) {
            showToast('Vous n\'êtes pas autorisé à modifier cette intervention.', 'danger');
            closeModal();
            return;
        }

        const titre = fieldValue(form, 'titre');
        const description = fieldValue(form, 'description');
        const priorite = fieldValue(form, 'priorite');
        const statut = fieldValue(form, 'statut');
        const allowedStatuses = [intervention.statut].concat(TRANSITIONS[intervention.statut] || []);
        const errors = {};

        if (!titre) {
            errors.titre = 'Le titre de l\'intervention est obligatoire.';
        }
        if (!description) {
            errors.description = 'La description est obligatoire.';
        }
        if (PRIORITES.indexOf(priorite) < 0) {
            errors.priorite = 'Veuillez choisir une priorité valide.';
        }
        if (allowedStatuses.indexOf(statut) < 0) {
            errors.statut = 'Le statut ne peut avancer que d\'une étape (En attente → En cours → Terminée).';
        }

        let idEquipement = null;
        const equipementValue = fieldValue(form, 'id_equipement');
        if (equipementValue) {
            const equipement = getEquipement(equipementValue);
            if (!equipement) {
                errors.id_equipement = 'L\'équipement sélectionné est introuvable.';
            } else {
                idEquipement = equipement.id;
            }
        }

        let idTechnicien = intervention.id_technicien;
        if (isAdmin(user)) {
            const technicienValue = fieldValue(form, 'id_technicien');
            if (technicienValue) {
                const technicien = getUser(technicienValue);
                if (!technicien || technicien.role !== 'Technicien') {
                    errors.id_technicien = 'Le technicien sélectionné est invalide.';
                } else {
                    idTechnicien = technicien.id;
                }
            } else {
                idTechnicien = null;
            }
        }

        if (Object.keys(errors).length) {
            setFormErrors(form, errors);
            return;
        }

        const previousStatus = intervention.statut;
        intervention.titre = titre;
        intervention.description = description;
        intervention.priorite = priorite;
        intervention.id_equipement = idEquipement;
        intervention.id_technicien = idTechnicien;
        if (statut !== previousStatus) {
            setInterventionStatus(intervention, statut);
        }
        saveState();
        closeModal();
        showToast('L\'intervention #' + intervention.id + ' a été mise à jour.', 'success');
        refreshRoute();
    }

    function handleAssignInterventionForm(form) {
        const user = currentUser();
        if (!user || !isAdmin(user)) {
            showToast('Action réservée aux administrateurs.', 'danger');
            return;
        }
        const intervention = getIntervention(fieldValue(form, 'id_intervention'));
        if (!intervention) {
            showToast('Intervention introuvable.', 'danger');
            return;
        }
        const technicienValue = fieldValue(form, 'id_technicien');
        let idTechnicien = null;
        if (technicienValue) {
            const technicien = getUser(technicienValue);
            if (!technicien || technicien.role !== 'Technicien') {
                showToast('Le technicien sélectionné est invalide.', 'danger');
                return;
            }
            idTechnicien = technicien.id;
        }
        intervention.id_technicien = idTechnicien;
        saveState();
        showToast(idTechnicien
            ? 'Intervention #' + intervention.id + ' affectée à ' + fullName(getUser(idTechnicien)) + '.'
            : 'L\'intervention #' + intervention.id + ' n\'est plus affectée.', 'success');
        refreshRoute();
    }

    function handleAddActionForm(form) {
        const user = currentUser();
        if (!user) {
            return;
        }
        const intervention = getIntervention(fieldValue(form, 'id_intervention'));
        if (!intervention) {
            showToast('Intervention introuvable.', 'danger');
            return;
        }
        if (!canManageIntervention(user, intervention)) {
            showToast('Vous n\'êtes pas autorisé à ajouter un compte rendu à cette intervention.', 'danger');
            return;
        }
        const description = fieldValue(form, 'description_action');
        if (!description) {
            setFormErrors(form, { description_action: 'Le compte rendu technique est obligatoire.' });
            return;
        }
        if (description.length < 5) {
            setFormErrors(form, { description_action: 'Le compte rendu doit contenir au moins 5 caractères.' });
            return;
        }
        state.actions.push({
            id: nextId(state.actions),
            id_intervention: intervention.id,
            id_utilisateur: user.id,
            description_action: description,
            date_intervention: new Date().toISOString()
        });
        saveState();
        showToast('Compte rendu ajouté au journal de l\'intervention #' + intervention.id + '.', 'success');
        refreshRoute();
    }

    function handleArticleForm(form) {
        const user = currentUser();
        if (!user || !isAdmin(user)) {
            showToast('Action réservée aux administrateurs.', 'danger');
            return;
        }
        const idValue = fieldValue(form, 'id');
        const editing = Boolean(idValue);
        const article = editing ? getArticle(idValue) : null;
        if (editing && !article) {
            showToast('Article introuvable.', 'danger');
            closeModal();
            return;
        }
        const titre = fieldValue(form, 'titre');
        const categorie = fieldValue(form, 'categorie');
        const probleme = fieldValue(form, 'probleme');
        const solution = fieldValue(form, 'solution');
        const errors = {};

        if (!titre) {
            errors.titre = 'Le titre de l\'article est obligatoire.';
        }
        if (KB_CATEGORIES.indexOf(categorie) < 0) {
            errors.categorie = 'Veuillez choisir une catégorie valide.';
        }
        if (!probleme) {
            errors.probleme = 'La description du problème est obligatoire.';
        }
        if (!solution) {
            errors.solution = 'La solution recommandée est obligatoire.';
        }
        if (Object.keys(errors).length) {
            setFormErrors(form, errors);
            return;
        }

        let savedArticleId;
        if (editing) {
            article.titre = titre;
            article.categorie = categorie;
            article.probleme = probleme;
            article.solution = solution;
            savedArticleId = article.id;
            showToast('L\'article « ' + titre + ' » a été mis à jour.', 'success');
        } else {
            const newArticle = {
                id: nextId(state.articles),
                titre: titre,
                categorie: categorie,
                probleme: probleme,
                solution: solution,
                id_auteur: user.id,
                created_at: new Date().toISOString()
            };
            state.articles.push(newArticle);
            savedArticleId = newArticle.id;
            showToast('L\'article « ' + titre + ' » a été publié dans la base de connaissances.', 'success');
        }
        saveState();
        closeModal();
        if (editing && parseHash().path === '/base-connaissances/' + savedArticleId) {
            refreshRoute();
        } else if (!editing) {
            navigateHash('#/base-connaissances/' + savedArticleId);
        } else {
            refreshRoute();
        }
    }

    function handleUserForm(form) {
        const user = currentUser();
        if (!user || !isAdmin(user)) {
            showToast('Action réservée aux administrateurs.', 'danger');
            return;
        }
        const idValue = fieldValue(form, 'id');
        const editing = Boolean(idValue);
        const target = editing ? getUser(idValue) : null;
        if (editing && !target) {
            showToast('Utilisateur introuvable.', 'danger');
            closeModal();
            return;
        }
        const prenom = fieldValue(form, 'prenom');
        const nom = fieldValue(form, 'nom');
        const email = fieldValue(form, 'email');
        const departement = fieldValue(form, 'departement');
        const editingSelf = Boolean(editing && target.id === user.id);
        const role = editingSelf ? target.role : fieldValue(form, 'role');
        const errors = {};

        if (!prenom) {
            errors.prenom = 'Le prénom est obligatoire.';
        }
        if (!nom) {
            errors.nom = 'Le nom est obligatoire.';
        }
        if (!email) {
            errors.email = 'L\'adresse email est obligatoire.';
        } else if (!validateEmail(email)) {
            errors.email = 'Le format de l\'adresse email est invalide.';
        } else if (state.users.some(function (item) {
            return normalizeText(item.email) === normalizeText(email) && (!editing || item.id !== target.id);
        })) {
            errors.email = 'Cette adresse email est déjà utilisée par un autre compte.';
        }
        if (ROLES.indexOf(role) < 0) {
            errors.role = 'Veuillez sélectionner un rôle valide.';
        }
        if (Object.keys(errors).length) {
            setFormErrors(form, errors);
            return;
        }

        if (editing) {
            target.prenom = prenom;
            target.nom = nom;
            target.email = email;
            target.role = role;
            target.departement = departement;
            saveState();
            closeModal();
            showToast('L\'utilisateur « ' + fullName(target) + ' » a été mis à jour.', 'success');
            refreshRoute();
            return;
        }

        const newUser = {
            id: nextId(state.users),
            nom: nom,
            prenom: prenom,
            email: email,
            role: role,
            departement: departement
        };
        state.users.push(newUser);
        saveState();
        closeModal();
        showToast('L\'utilisateur « ' + fullName(newUser) + ' » a été créé.', 'success');
        refreshRoute();
    }

    function handleEquipmentForm(form) {
        const user = currentUser();
        if (!user || !isAdmin(user)) {
            showToast('Action réservée aux administrateurs.', 'danger');
            return;
        }
        const idValue = fieldValue(form, 'id');
        const editing = Boolean(idValue);
        const equipement = editing ? getEquipement(idValue) : null;
        if (editing && !equipement) {
            showToast('Équipement introuvable.', 'danger');
            closeModal();
            return;
        }
        const nom = fieldValue(form, 'nom');
        const categorie = fieldValue(form, 'categorie');
        const statut = fieldValue(form, 'statut');
        const codeInventaire = fieldValue(form, 'code_inventaire');
        const marque = fieldValue(form, 'marque');
        const modele = fieldValue(form, 'modele');
        const numeroSerie = fieldValue(form, 'numero_serie');
        const dateAcquisition = fieldValue(form, 'date_acquisition');
        const utilisateurValue = fieldValue(form, 'id_utilisateur');
        const description = fieldValue(form, 'description');
        const errors = {};

        if (!nom) {
            errors.nom = 'Le nom de l\'équipement est obligatoire.';
        }
        if (EQUIPEMENT_CATEGORIES.indexOf(categorie) < 0) {
            errors.categorie = 'Veuillez choisir une catégorie valide.';
        }
        if (EQUIPEMENT_STATUTS.indexOf(statut) < 0) {
            errors.statut = 'Veuillez choisir un statut valide.';
        }
        if (!codeInventaire) {
            errors.code_inventaire = 'Le code d\'inventaire est obligatoire.';
        } else if (state.equipements.some(function (item) {
            return normalizeText(item.code_inventaire) === normalizeText(codeInventaire) && (!editing || item.id !== equipement.id);
        })) {
            errors.code_inventaire = 'Ce code d\'inventaire est déjà utilisé par un autre équipement.';
        }
        if (!marque) {
            errors.marque = 'La marque est obligatoire.';
        }
        if (!modele) {
            errors.modele = 'Le modèle est obligatoire.';
        }
        if (dateAcquisition && !/^\d{4}-\d{2}-\d{2}$/.test(dateAcquisition)) {
            errors.date_acquisition = 'La date d\'acquisition est invalide.';
        }
        let idUtilisateur = null;
        if (utilisateurValue) {
            const assigned = getUser(utilisateurValue);
            if (!assigned) {
                errors.id_utilisateur = 'L\'utilisateur sélectionné est introuvable.';
            } else {
                idUtilisateur = assigned.id;
            }
        }
        if (Object.keys(errors).length) {
            setFormErrors(form, errors);
            return;
        }

        const data = {
            nom: nom,
            categorie: categorie,
            description: description,
            code_inventaire: codeInventaire,
            marque: marque,
            modele: modele,
            numero_serie: numeroSerie,
            date_acquisition: dateAcquisition || null,
            statut: statut,
            id_utilisateur: idUtilisateur
        };

        if (editing) {
            Object.keys(data).forEach(function (key) {
                equipement[key] = data[key];
            });
            saveState();
            closeModal();
            showToast('L\'équipement « ' + equipement.nom + ' » a été mis à jour.', 'success');
            refreshRoute();
            return;
        }

        const newEquipement = Object.assign({ id: nextId(state.equipements) }, data);
        state.equipements.push(newEquipement);
        saveState();
        closeModal();
        showToast('L\'équipement « ' + newEquipement.nom + ' » a été ajouté au parc.', 'success');
        refreshRoute();
    }

    function handleFormSubmit(form) {
        const type = form.dataset.form;
        switch (type) {
            case 'login':
                handleLoginForm(form);
                return;
            case 'create-intervention':
                handleCreateInterventionForm(form);
                return;
            case 'edit-intervention':
                handleEditInterventionForm(form);
                return;
            case 'assign-intervention':
                handleAssignInterventionForm(form);
                return;
            case 'add-action':
                handleAddActionForm(form);
                return;
            case 'article-modal':
                handleArticleForm(form);
                return;
            case 'user-modal':
                handleUserForm(form);
                return;
            case 'equipment-modal':
                handleEquipmentForm(form);
                return;
            default:
                return;
        }
    }

    function applyFilterValue(scope, key, value) {
        if (!ui.filters[scope] || !(key in ui.filters[scope])) {
            return;
        }
        if (ui.filters[scope][key] === value) {
            return;
        }
        ui.filters[scope][key] = value;
        refreshRoute();
    }

    function handleQuickAssign(select) {
        const user = currentUser();
        if (!user || !isAdmin(user)) {
            showToast('Action réservée aux administrateurs.', 'danger');
            refreshRoute();
            return;
        }
        const intervention = getIntervention(Number(select.dataset.assignIntervention));
        if (!intervention) {
            showToast('Intervention introuvable.', 'danger');
            refreshRoute();
            return;
        }
        let idTechnicien = null;
        if (select.value) {
            const technicien = getUser(Number(select.value));
            if (!technicien || technicien.role !== 'Technicien') {
                showToast('Le technicien sélectionné est invalide.', 'danger');
                refreshRoute();
                return;
            }
            idTechnicien = technicien.id;
        }
        intervention.id_technicien = idTechnicien;
        saveState();
        showToast(idTechnicien
            ? 'Intervention #' + intervention.id + ' affectée à ' + fullName(getUser(idTechnicien)) + '.'
            : 'L\'intervention #' + intervention.id + ' n\'est plus affectée.', 'success');
        refreshRoute();
    }

    function bindEvents() {
        window.addEventListener('hashchange', function () {
            renderRoute();
        });

        window.addEventListener('resize', function () {
            if (window.innerWidth > 1024) {
                closeSidebar();
            }
        });

        document.addEventListener('click', function (event) {
            const target = event.target;
            if (!target || typeof target.closest !== 'function') {
                return;
            }
            const actionElement = target.closest('[data-action]');
            if (actionElement) {
                handleAction(actionElement, event);
                return;
            }
            if (target.closest('#modal-root a[href^="#/"]')) {
                closeModal();
                return;
            }
            if (target.matches('[data-modal-backdrop]')) {
                closeModal();
            }
        });

        document.addEventListener('submit', function (event) {
            const form = event.target;
            if (!form || !form.matches || !form.matches('form[data-form]')) {
                return;
            }
            event.preventDefault();
            handleFormSubmit(form);
        });

        document.addEventListener('input', function (event) {
            const field = event.target;
            if (!field || field.tagName !== 'INPUT' || !field.dataset || !field.dataset.filter) {
                return;
            }
            applyFilterValue(field.dataset.scope, field.dataset.filter, field.value);
        });

        document.addEventListener('change', function (event) {
            const target = event.target;
            if (!target || !target.matches) {
                return;
            }
            if (target.id === 'profile-switch') {
                const nextUser = getUser(Number(target.value));
                if (nextUser) {
                    loginAs(nextUser);
                }
                return;
            }
            if (target.matches('select[data-filter]')) {
                applyFilterValue(target.dataset.scope, target.dataset.filter, target.value);
                return;
            }
            if (target.matches('select[data-assign-intervention]')) {
                handleQuickAssign(target);
            }
        });

        document.addEventListener('keydown', function (event) {
            const modalRoot = document.getElementById('modal-root');
            const modalOpen = Boolean(modalRoot && modalRoot.innerHTML);
            if (event.key === 'Escape') {
                if (modalOpen) {
                    event.preventDefault();
                    closeModal();
                } else {
                    closeSidebar();
                }
                return;
            }
            if (event.key !== 'Tab' || !modalOpen) {
                return;
            }
            const focusables = modalFocusable();
            if (!focusables.length) {
                event.preventDefault();
                const modal = modalRoot.querySelector('.modal');
                if (modal && typeof modal.focus === 'function') {
                    modal.focus();
                }
                return;
            }
            const first = focusables[0];
            const last = focusables[focusables.length - 1];
            const active = document.activeElement;
            if (event.shiftKey) {
                if (active === first || !modalRoot.contains(active)) {
                    event.preventDefault();
                    last.focus();
                }
            } else if (active === last || !modalRoot.contains(active)) {
                event.preventDefault();
                first.focus();
            }
        });
    }

    function bootDemo() {
        state = loadState();
        ui.filters = defaultFilters();
        ui.lastPathKey = null;
        bindEvents();
        const user = currentUser();
        const initialHash = window.location.hash;
        if (!initialHash || initialHash === '#' || initialHash === '#/') {
            replaceHashSilently(user ? homeFor(user) : '#/login');
        }
        renderRoute();
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', bootDemo);
    } else {
        bootDemo();
    }

})();
