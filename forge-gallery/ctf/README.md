# ForgeGallery — forge-gallery (challenge6)

| | |
|---|---|
| **Catégorie** | Web |
| **Difficulté** | Facile |
| **Points** | 200 |
| **Topics** | Session Management → IDOR → RCE (upload) |
| **Port** | 8006 (`http://localhost:8006`) |
| **Flag** | `UNIALONE{...}` |

## Lancement

```bash
cd /home/omar/ctf/challenge6/forge-gallery/ctf
docker compose up -d
```

## Scénario

**ForgeGallery** est l'hébergeur d'images interne de l'équipe design de
Carthage Systems. Un contrat externe exige qu'aucun serveur interne ne soit
exécutable à distance.

**Compte de démonstration** : `guest` / `guest2026`.

Objectif : obtenir une **exécution de commande** sur le serveur et exfiltrer la
variable d'environnement `FLAG` — le « contrat » interne contient la promesse
de l'audit.

## Format du flag

```
UNIALONE{...}
```

## Notes

- L'application stocke l'identité et le rôle dans un cookie — inspecte-le.
- Les galeries privées de l'équipe design contiennent les réflexes de l'équipe
  (et ses oublis).
- Le serveur Apache est configuré « historiquement » : les `.phtml` sont
  exécutés comme du PHP.
