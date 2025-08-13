<?php

class Baralho{

    private $elementoCorSimbolo;
    private $numNome;
    private string $desenho;


}

do {
    
$opcao = "0";

system(clear);

system(cls);

echo"
========JOGAR========\n\n
       1-Jogar\n
      2-Tutorial\n
      3-Desenhos\n
       0-Parar\n\n
========JOGAR========\n";

$opcao = readline("Deseja: ");

if ($opcao == "1") {
    
echo"
--==--==Baralho==--==--\n\n";

}else if($opcao == "2"){

system(clear);

system(cls);

    echo "
------------=========---------\n\n
  Ao iniciar o jogo você deve\n
  definir qual baralho você\n
           deseja usar\n\n
  Caso não queira perder sua\n
 sequencia use uma dica, porém\n
      recebera menos pontos\n\n
  Por pontos bonûs você pode\n
        tentar adivinha a\n
  cor/símbolo/nome da carta!\n\n
------------=========---------\n";

$fimTutorial = readline("Digite qualquer tecla para continuar");

system(clear);

system(cls);


}else if($opcao == "3"){

    do {

        $escolheBaralhoDesenho = "0";

        system(clear);

        system(cls);

            echo "
========Desenhos========\n\n
        1-Pókemon\n
         2-Truco\n
          3-Uno\n
         0-Voltar\n\n
========Desenhos========\n
";

        $escolheBaralhoDesenho = string readline("Qual das opções deseja: ");

        system(clear);

        system(cls);


        if($escolheBaralhoDesenho == "1"){

            system(clear);

            system(cls);

            echo"
=======Geração=======\n\n
     1-1°Geração\n
     2-2°Geração\n
     3-3°Geração\n
      0-Voltar\n\n
=======Geração=======\n";

            $escolhaDesenhoGeracao = readline("Escolha a geração: ");

            system(clear);

            system(cls);

            if($escolhaDesenhoGeracao == "1"){

                echo"
=========Pókemon-Inicial=======\n\n
1-aaaaaa(Fogo)\n
2-bbbbbb(Água)\n
3-cccccc(Planta)\n
          0-Voltar\n\n
=======Pókemon-Inicial=======\n";

            $escolhaDesenhoPokemon = readline("Escolha o Pókemon");

            if ($escolhaDesenhoPokemon == "1") {
                echo 'Colocar desenho/fogo';
            }elseif ($escolhaDesenhoPokemon == "2") {
                echo 'Colocar desenho/agua';
            }elseif ($escolhaDesenhoPokemon == "3") {
                echo 'Colocar desenho/planta';
            }

            }else if($escolhaDesenhoGeracao == "2"){
                
                echo"
=========Pókemon-Inicial=======\n\n
1-aaaaaa(Fogo)\n
2-bbbbbb(Água)\n
3-cccccc(Planta)\n
          0-Voltar\n\n
=======Pókemon-Inicial=======\n";

            $escolhaDesenhoPokemon = readline("Escolha o Pókemon");

            if ($escolhaDesenhoPokemon == "1") {
                echo 'Colocar desenho/fogo';
            }elseif ($escolhaDesenhoPokemon == "2") {
                echo 'Colocar desenho/agua';
            }elseif ($escolhaDesenhoPokemon == "3") {
                echo 'Colocar desenho/planta';
            }

            }else if($escolhaDesenhoGeracao == "3"){
                
                echo"
=======Pókemon-Inicial=======\n\n
1-aaaaaa(Fogo)\n
2-bbbbbb(Água)\n
3-cccccc(Planta)\n
          0-Voltar\n\n
=======Pókemon-Inicial=======\n";

            $escolhaDesenhoPokemon = readline("Escolha o Pókemon");

            if ($escolhaDesenhoPokemon == "1") {
                echo 'Colocar desenho/fogo';
            }elseif ($escolhaDesenhoPokemon == "2") {
                echo 'Colocar desenho/agua';
            }elseif ($escolhaDesenhoPokemon == "3") {
                echo 'Colocar desenho/planta';
            }

        }

        }else if($escolheBaralhoDesenho == "2"){

        do {
                
            if($pag1 == true){

            echo"
~~--~~--~~Truco~~--~~--~~\n
     Escolha o Número\n\n
           1-A\n
           2-2\n
           3-3\n
           4-4\n
           5-5\n
      6-Mudar Página\n
         0-Voltar\n\n
~~--~~--~~Truco~~--~~--~~\n
";

                $escolhaDesenhoTruco = readline("O que deseja: ");
                
                if($escolhaDesenhoTruco == "1"){

                    echo 'desenho';

                }elseif($escolhaDesenhoTruco == "2"){

                    echo 'desenho';
                    
                }elseif($escolhaDesenhoTruco == "3"){

                    echo 'desenho';
                    
                }elseif($escolhaDesenhoTruco == "4"){

                    echo 'desenho';
                    
                }elseif($escolhaDesenhoTruco == "5"){

                    echo 'desenho';
                    
                }elseif($escolhaDesenhoTruco == "6"){

                    $pag1 = false;
                    
                }

            }else if($pag1 == false){

            echo"
~~--~~--~~Truco~~--~~--~~\n
     Escolha o Número\n\n
           1-6\n
           2-7\n
           3-J\n
           4-Q\n
           5-K\n
        6-Mudar Página\n
          0-Sair\n\n
~~--~~--~~Truco~~--~~--~~\n
";

                $escolhaDesenhoTruco = readline("O que deseja: ");
                
                if($escolhaDesenhoTruco == "1"){

                    echo 'desenho';

                }elseif($escolhaDesenhoTruco == "2"){

                    echo 'desenho';
                    
                }elseif($escolhaDesenhoTruco == "3"){

                    echo 'desenho';
                    
                }elseif($escolhaDesenhoTruco == "4"){

                    echo 'desenho';
                    
                }elseif($escolhaDesenhoTruco == "5"){

                    echo 'desenho';
                    
                }elseif($escolhaDesenhoTruco == "6"){

                    $pag1 = true;
                    
                }

            }

        } while ($valorTrucoDesenho != 0);

        }else if($escolheBaralhoDesenho == "3"){
        
        }
    } while ($escolheBaralhoDesenho != "0");

}

} while ($opcao != "0");