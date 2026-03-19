<?php
use Behat\MinkExtension\Context\MinkContext;

class FeatureContext extends MinkContext
{
    /**
     * @Given /^I am on the login page$/
     */
    public function iAmOnTheLoginPage()
    {
        // Chemin vers ton contrôleur Connexion/controller/conn.php
        $this->visitPath("/Connexion/controller/conn.php");
    }

    /**
     * @Then /^I should be on the home page$/
     */
    public function iShouldBeOnTheHomePage()
    {
        // Vérification de la redirection vers l'accueil
        $this->assertSession()->addressEquals($this->locatePath("/Accueil/controleur/Accueil.php"));
    }
}




