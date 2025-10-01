<?php
    use PHPMailer\PHPMailer\PHPMailer;
    use PHPMailer\PHPMailer\Exception;

    require 'PHPMailer/src/Exception.php';
    require 'PHPMailer/src/PHPMailer.php';
    require 'PHPMailer/src/SMTP.php';

    $mail = new PHPMailer(true);


    if(isset($_POST['william']))
    {
        $nome = htmlspecialchars($_POST['nome']);
        $email = htmlspecialchars($_POST['email']);
        $mensagem = htmlspecialchars($_POST['mensagem']);
        $assunto = htmlspecialchars($_POST['assunto']);

        try{
            //configuração
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->Username = 'williamalexsander610@gmail.com';
            $mail->Password = 'hdgrmuflsaqwjoip';
            $mail->SMTPSecure = 'tls';           
            $mail->Port = 587;  
            $mail->SMTPAuth = true;
            
            //Remetente e destinatario
            $mail->setFrom("williamalexsander610@gmail.com", "William");
            $mail->addCC($email, $nome);
            $mail->addAddress("williamalexsander610@gmail.com", "William");

            //Configuração do email
            $mail->isHTML(true);
            $mail->Body = $mensagem;
            $mail->Subject = "Testando aqui";

            $mail->send();
            echo "Mensagem enviada com sucesso!";
            header("Location: william.php?status=1");
        }catch(Exception $e)
        {
            echo "Erro ao enviar: ".$e;
        }
    }
    if(isset($_POST['rainan']))
    {
        $nome = htmlspecialchars($_POST['nome']);
        $email = htmlspecialchars($_POST['email']);
        $mensagem = htmlspecialchars($_POST['mensagem']);
        $assunto = htmlspecialchars($_POST['mensagem']);

        try{
            //configuração
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->Username = 'williamalexsander610@gmail.com';
            $mail->Password = 'hdgrmuflsaqwjoip';
            $mail->SMTPSecure = 'tls';           
            $mail->Port = 587;  
            $mail->SMTPAuth = true;
            
            //Remetente e destinatario
            $mail->setFrom("williamalexsander610@gmail.com", "William");
            $mail->addCC($email, $nome);
            $mail->addAddress("williamalexsander610@gmail.com", "William");

            //Configuração do email
            $mail->isHTML(true);
            $mail->Body = $mensagem;
            $mail->Subject = "Testando aqui";

            $mail->send();
            echo "Mensagem enviada com sucesso!";
            header("Location: rainan.php?status=1");
        }catch(Exception $e)
        {
            echo "Erro ao enviar: ".$e;
        }
    }

    echo"<pre>";
    print_r($_POST);
    echo"</pre>";
?>