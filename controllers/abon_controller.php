<?php 
   $ECOLE = ecole::ECOLE_INFO();

if (isset($_POST['valider'])) {


  $code = htmlspecialchars($_POST['code']);

  if (empty($_POST['code'])) {

    $erreur ="Saisissez le de réabonnement";

      }else{

        
        $data  = ecole::ECOLE_INFO();
       
         if ($data) {
          
          //if (password_verify($_POST['code'],$data[0]['CODE']) ) {
            
              if ($data[0]['TYPE']==0) {
                $newDate = date('Y-m-d', strtotime("+ 1 month") ) ;
                $CodeValeur = "#".date('m')+12 .date('m')*9 ."$".date('d')+24 ."".date('d')*59 ."/".date('Y')+52 ."*".date('d')+66 ."".date('d')*3;
               
                $newCode = password_hash($CodeValeur, PASSWORD_DEFAULT);
                ecole::MODIFICATION_CODE($newDate,$newCode);
                redirect('home');

              }elseif ($data[0]['TYPE']==1) {
                $newDate = date('Y-m-d', strtotime("+ 3 month") ) ;
                $CodeValeur = "#".date('m')+12 .date('m')*9 ."$".date('d')+24 ."".date('d')*59 ."/".date('Y')+52 ."*".date('d')+66 ."".date('d')*3;
                $newCode = password_hash($CodeValeur, PASSWORD_DEFAULT);
                ecole::MODIFICATION_CODE($newDate,$newCode);
                redirect('home');

              }elseif ($data[0]['TYPE']==2) {
                $newDate = date('Y-m-d', strtotime("+ 9 month") ) ;
                $CodeValeur = "#".date('m')+12 .date('m')*9 ."$".date('d')+24 ."".date('d')*59 ."/".date('Y')+52 ."*".date('d')+66 ."".date('d')*3;
                $newCode = password_hash($CodeValeur, PASSWORD_DEFAULT);
                ecole::MODIFICATION_CODE($newDate,$newCode);
                redirect('home');
              }else {
                
              }
                  
                  

        //  }else

        //  {
          //  $erreur="Le code est incorret !!!";
            
        //  }
  
         }
        
    
  }

  
   }

   $ECOLE = ecole::ECOLE_INFO();
