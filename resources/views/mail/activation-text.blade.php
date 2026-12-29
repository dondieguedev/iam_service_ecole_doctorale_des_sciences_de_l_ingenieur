Bonjour {{ $name }},

Un administrateur vous a attribue le role "{{ $role }}" sur la plateforme ED-SDI.

---
VOTRE CODE D'ACTIVATION : {{ $code }}
---

Pour activer votre compte :
{{ $activationUrl }}

Ce code expire dans 48 heures.
Si vous n'avez pas demande cette activation, ignorez ce message.

---
Universite d'Abomey-Calavi
Ecole Doctorale des Sciences de l'Ingenieur
{{ config('app.url') }}
