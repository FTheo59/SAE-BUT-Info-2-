Feature: Connexion Utilisateur

  Scenario: L'utilisateur entre ses identifiants valides
    Given l'utilisateur est sur la page de connexion
    When il saisit son identifiant "Trystan.Krajewski@uphf.fr"
    And il saisit son mot de passe "test1"
    Then il est connecté


  Scenario: L'utilisateur entre ses identifiants invalides
    Given l'utilisateur est sur la page de connexion
    When il saisit son identifiant "Trystan.Krajewski@uphf.fr"
    And il saisit son mot de passe "test2"
    Then il n'est pas connecté