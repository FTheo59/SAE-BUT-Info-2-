<?php

use Behat\Behat\Context\Context;
use Behat\MinkExtension\Context\MinkContext;

class FeatureContext extends MinkContext
{
    /**

    @Then /^(?:|je )devrais être sur "(?P<page>[^"]+)"$/*/
    public function jeDevraisEtreSurLaPage($page){
        $this->assertSession()->addressEquals($this->locatePath($page));}
}




