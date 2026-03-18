Feature: Connection to GAE portal
  En tant que utilisateur
  Je veux me connecter a l'application

  Scenario: Connexion reussie
    Given Je suis sur la page de login
    When je rentre un email avec "matthis.lustremant@uphf.fr"
    And Je rentre un mot de passe avec "Bonjour"
    And appuie sur se connecter
    Then Je devrais etre sur la page Acceuil
    And Je devrais voir le tableau de bord

  Scenario: connexion refuser
    Given Je suis sur la page de login
    When je rentre un email avec "matthis.lustremant@uphf.fr"
    And Je rentre un mot de passe avec "Bonjour2"
    And appuie sur se connecter
    Then Je devrais voir une erreur