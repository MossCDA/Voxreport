# VoxReport

> Application web de création de rapports par dictée vocale.  
> Développée par Moss (El mohcine Schamel) — CDA RNCP Niveau 6

---

## Présentation

VoxReport permet de créer, signer et archiver des rapports d'intervention par **dictée vocale**, sans clavier. Conçu pour les environnements opérationnels où la saisie manuelle est contraignante.

**Cibles opérationnelles** : police municipale, sécurité privée, inspection du travail, sapeurs-pompiers, agents de terrain.

---

## Fonctionnalités

- 🎙 **Transcription vocale** — Web Speech API, sans dépendance cloud
- ✍️ **Signature électronique** — canvas HTML5, horodatée
- 📄 **Génération PDF** — export automatique via FPDF
- 👥 **Workflow multi-rôles** — citoyen / agent / administrateur
- 🔒 **Authentification** — sessions PHP sécurisées, PDO

---

## Stack technique

| Composant | Technologie |
|-----------|-------------|
| Backend   | PHP 8 — architecture MVC maison |
| Base de données | MySQL / MariaDB — PDO |
| Frontend  | HTML/CSS/JS vanilla |
| Transcription | Web Speech API (navigateur) |
| Signature | Canvas HTML5 |
| PDF | FPDF |
| Serveur | Apache (XAMPP compatible) |

---

## Installation

```bash
# 1. Cloner le repo dans htdocs
git clone https://github.com/MossCDA/VoxReport.git C:/xampp/htdocs/voxreport

# 2. Créer la base de données
# Importer database/voxreport.sql dans phpMyAdmin

# 3. Configurer
# Éditer config/config.php si nécessaire (DB_HOST, DB_NAME, DB_USER, DB_PASS)

# 4. Accéder
# http://localhost/voxreport/public
```

---

## Architecture MVC

```
voxreport/
├── app/
│   ├── controllers/     # AdminController, AgentController, CitoyenController...
│   ├── core/            # Router, Auth, Database, Model
│   ├── lib/             # PVGenerator, FPDF
│   ├── models/          # SignalementModel, UtilisateurModel...
│   └── views/           # admin/, agent/, citoyen/, shared/
├── config/
│   └── config.php       # Configuration centrale
├── database/            # Scripts SQL
└── public/              # Point d'entrée — index.php, .htaccess
```

---

## Licence

VoxReport est distribué sous **licence duale** — voir `LICENSE.txt`.

| Usage | Licence |
|-------|---------|
| Personnel, académique, recherche | ✅ Gratuit |
| Institutionnel, commercial, opérationnel | 📩 Licence commerciale |

Contact : [github.com/MossCDA](https://github.com/MossCDA)

---

*VoxReport — El mohcine Schamel · 2026*
