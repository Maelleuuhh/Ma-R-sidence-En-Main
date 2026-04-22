<?php


namespace api\core\services;
use api\core\middleware\Secure;
use api\core\services\Controller;





/*
J'ai un doute sur l'utilitée de le mettre en static
Il manque des get et les verification sont encore maigres c'est une v1 pour avoir une beta de l'api.

*/


#Je présume que dans post tt ce qui est le check du body on le fait dans le controleur
class Route {
    public function __construct() {

    }
    public static function get(string $uri, array $context, array $body){
        switch($context[1]){
            case"dashboard":
                if($context[2]===null){
                    #Controller::data_dashboard(body);?? tf pk j'ai fait ca ??
                    }


                else{
                    switch($context[2]){
                        case "entreprise":
                            if($context[3]=="annonces" && $context[4]==null){
                                #Controller::get_annonces(body);

                            }

                            else if($context[3]=="devis" && $context[4]==null){
                                #Controller::get_devis(body);
                            }
                        break;

                        case "proprietaire":
                            echo "prop";

                        break;

                        case "conseil_syndic":
                            if($context[3]==="archive"&& $context[4]==null){
                                #Controller::get_archives()
                            }
                        break;
                        case "syndic":
                            echo "synd";
                        }
                        break;
                    break;
                }
        }



    }


    public static function post(string $uri,array $context , array $body){
        switch($context[1]){
            case 'login' :
                #Controller::login(body);
                return;


            case 'signup':
                #Controller::signup(body);
                return;



            case 'dashboard':
                switch($context[2]){
                    case 'syndic':
                        echo " syndic";
                        switch($context[3]){
                            case "devis": #ici c'est dans l'eventualité que le syndic peut decider tout seul de quel devis accepter(plus pratique )
                               if($context[4]===null){
                                   #Controller::devis_syndic(body)}
                            }
                            break;
                            case "change_etat":
                                 if($context[4]===null){
                                    #Controller::change_etat(body);
                                    }
                            break;
                            case "change_prem_user":
                                 if($context[4]===null){
                                    #Controller::change_prem_user(body);
                                    }
                            break;
                            case "creation_espace":
                                if($context[4]===null){
                                    #Controller::creation_espace(body);
                                    }
                            break;
                            case "notificaiton":
                                if($context[4]===null){
                                    #Controller::notificaiton(body);
                                    }
                            break;
                            case "appel_offre":
                                if($context[4]===null){
                                    #Controller::appel_offre(body);
                                    }
                            break;
                            default:
                                echo"error 404";
                                http_response_code(404);
                            break;





                    case 'entreprise':
                        echo "Dashboard entreprise";
                        switch($context[3]){
                            case "devis":
                               if($context[4]==null){
                                   #Controller::devis_entrepise(body)
                                   }
                            }
                            }
                        break;

                    case 'proprietaire':
                        echo "Dashboard proprietaire";
                        switch($context[3]){
                           case "vote":
                               if($context[4]==null){
                                   #Controller::vote(body)
                                   }


                            }
                        break;

                    case 'conseil_syndic':
                        if($context[3]=='archiver' && $context[4]==null){
                            #Controller::archiver(body);
                            }

                        break;

                    case 'resident':
                        echo "Dashboard resident";
                        switch($context[3]){
                           case "signaler_travaux":
                               if($context[4]==null){
                                   #Controller::signaler_travaux(body)
                                   }


                            }
                        break;


                }
            break;



        }

    }
    public static function dispatch($method,$uri)
      {
          $uri=Secure::url($uri);
          $segments = array_values(array_filter(explode('/', $uri)));
          $body = in_array($method, ['POST', 'PUT', 'PATCH']) ? Secure::body() : [];
          $context = [
                $segments[1] ?? null,
                $segments[2] ?? null,
                $segments[3] ?? null,
                $segments[4] ?? null,
                $segments[5] ?? null
              ];

          switch($method){
              case 'GET':
                    return self::get($uri,$context,$body);


              case 'POST':
                    return self::post($uri,$context,$body);

              case 'DELETE':
                    echo "later";

              default:
                 http_response_code(404);
                 return "404 not found";
          }
      }



}
?>
