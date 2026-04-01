Feature: Envoi de justificatif

  Scenario: L'utilisateur envoie un justificatif valide
    Given l utilisateur est connecte
    When il saisit une date de debut "2026-03-30 08:00:00"
    And il saisit une date de fin "2026-03-30 10:00:00"
    And il choisit le motif "Maladie"
    And il ajoute un justificatif "preuve.pdf"
    Then le justificatif est enregistre

  Scenario: L'utilisateur envoie un justificatif sans fichier
    Given l utilisateur est connecte
    When il saisit une date de debut "2026-03-30 08:00:00"
    And il saisit une date de fin "2026-03-30 10:00:00"
    And il choisit le motif "Maladie"
    Then le justificatif est refuse

  Scenario: L'utilisateur envoie un justificatif avec des dates invalides
    Given l utilisateur est connecte
    When il saisit une date de debut "2026-03-30 08:00:00"
    And il saisit une date de fin "2026-03-29 10:00:00"
    And il choisit le motif "Maladie"
    And il ajoute un justificatif "preuve.pdf"
    Then le justificatif est refuse