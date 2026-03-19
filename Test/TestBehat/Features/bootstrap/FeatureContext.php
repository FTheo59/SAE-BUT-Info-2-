<?php

use Behat\Behat\Context\Context;

use Behat\Gherkin\Node\PyStringNode;
use Behat\Gherkin\Node\TableNode;
use Behat\Behat\Tester\Exception\PendingException;
use Behat\Step\Given;
use Behat\Step\Then;
use Behat\Step\When;

require_once __DIR__ . '/../../../../modele/AccountM.php';

class FeatureContext implements Context
{

    private $login;
    private $user;
    private $connected;

    #[Given("l'utilisateur est sur la page de connexion")]
    public function lutilisateurEstSurLaPageDeConnexion()
    {
        $this->login = new AccountM();
        $this->connected = false;
    }

    #[When("il saisit son identifiant :arg1")]
    public function ilSaisitSonIdentifiant($arg1)
    {
        $this->user = $this->login->getUserByEmail($arg1);
        if (!$this->user) {
            throw new \Exception("Utilisateur non trouvé en BDD : " . $arg1);
        }
    }

    #[When("il saisit son mot de passe :arg1")]
    public function ilSaisitSonMotDePasse($arg1)
    {
        if ($this->user) {
            $this->connected = $this->login->verifyPassword($arg1, $this->user['password']);
        } else {
            $this->connected = false;
        }
    }

    #[Then("il est connecté")]
    public function ilEstConnecte()
    {
        assert($this->connected == true);
    }

    #[Then("il n'est pas connecté")]
    public function ilNestPasConnecte()
    {
        assert($this->connected == false);
    }

}