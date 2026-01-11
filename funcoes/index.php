<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>funções matemáticas</title>
</head>
<body>
    <?php
        //função abs ela retira o sinal e retorna ovalor absoluto
        $r = abs(-500);
        print("A resposta é $r <br>"); 
        
        //função de conversão de bases númericas
        $n = base_convert(254,  10, 2);
        print("A resposta é $n <br>");

        //função para ver maior e menor valor
        //min() max()
         $m= min(5,2);
         print("A resposta é $m<br>");
         
         //variavel do valor de pi
         $pi= pi();
         print("o valor de pi é $pi <br>");

         //funação de potencia

         $potencia = pow(2,3);
         print("A resposta é $potencia <br>");

         //funções para calcular seno, coseno e tangente
         //sin(), cos(),tan()

         //função para calcular raiz quadrada. 

         $raiz = sqrt(25);
         print("A resposta é $raiz <br>");
         //raiz cúbica
         $raiz_cubica= 27 **(1/3);
         print("A resposta é $raiz_cubica <br>");

         print("10" / "2");
    ?>
</body>
</html>