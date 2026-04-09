Feature: Examen d un justificatif

  Scenario: Validation d un justificatif pour certaines absences
    Given un justificatif existe avec des absences
    When le responsable selectionne les absences "1,2"
    And il ajoute un commentaire "Justificatif valide"
    And il valide le justificatif
    Then les absences selectionnees sont approuvees
    And les autres absences sont refusees

  Scenario: Refus total d un justificatif
    Given un justificatif existe avec des absences
    When le responsable ne selectionne aucune absence
    And il ajoute un commentaire "Refus du justificatif"
    And il valide le justificatif
    Then toutes les absences sont refusees

  Scenario: Validation sans commentaire
    Given un justificatif existe avec des absences
    When le responsable selectionne les absences "1"
    And il valide le justificatif
    Then le justificatif est traite quand meme