<?php

// Frontend - React Application

Frontend for I-Gym developed with React 18.

## Structure

- **public/** - Assets publics
- **src/components/** - Composants React réutilisables
- **src/pages/** - Pages de l'application
- **src/hooks/** - Custom React hooks
- **src/services/** - Services API
- **src/store/** - Gestion d'état (Zustand)
- **src/styles/** - Styles CSS/Tailwind
- **src/utils/** - Utilitaires

## Installation

```bash
npm install
npm run dev
```

L'application sera accessible à http://localhost:5173

## Configuration

Créer un fichier `.env.local` :

```
VITE_API_URL=http://localhost:8000/api
VITE_APP_NAME=I-Gym
```

## Build

```bash
npm run build
npm run preview
```
