<?php

class DefaultController extends AbstractController
{
    public function index() : void
    {
        $this->render("index", []);
        
        //test avec la méthode findAll()
        $userManager = new UserManager();
        $users = $userManager->findAll();
        
        foreach ($users as $user) {
            echo $user->getFirstName() . "<br>";
        }
        
        //test avec la méthode findOne()
        $user = $userManager->findOne(1);
        if ($user) {
            echo $user->getLastName();
        } 
        
        else 
        {
            echo "Utilisateur non trouvé";
            
        }
        
        //test avec la méthode create()
        $newUser = new User(
            "Rupi",
            "Kaur",
            "rupi@kaur.com",
            "123456789",
            date("Y-m-d H:i:s")
        );
        
        $userManager->create($newUser);
        
        //test avec la méthode update()
        $newUser->setFirstName("Lina");
        $userManager->update($newUser);
        
        //test avec la méthode delete()
        $userManager->delete($newUser);
    }
}