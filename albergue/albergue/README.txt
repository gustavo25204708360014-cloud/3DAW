PROJETO ALBERGUE - BACK-END INICIAL

TECNOLOGIAS
- PHP procedural
- MySQL
- MySQLi
- Sessões PHP

INSTALAÇÃO
1. Copie a pasta albergue_backend para C:\xampp\htdocs\.
2. Inicie Apache e MySQL no XAMPP.
3. Crie um banco chamado albergue.
4. Importe estrutura_banco.sql pelo phpMyAdmin.
5. Confira os dados de conexão em conexao.php.
6. Acesse http://localhost/albergue_backend/.

NÍVEIS DE USUÁRIO
O SQL cria:
- id_nivel = 1: administrador
- id_nivel = 2: cliente

IMPORTANTE SOBRE O ADMINISTRADOR
Por segurança, o SQL não cria uma senha padrão. Cadastre um usuário cliente pela tela de cadastro e depois altere seu id_nivel para 1 diretamente no phpMyAdmin:
UPDATE usuarios SET id_nivel = 1 WHERE email = 'seu-email@exemplo.com';

COMO ENVIAR DADOS
Os arquivos de processamento recebem dados por POST. Como o front-end será desenvolvido depois, você pode testar com formulários HTML simples ou ferramentas de teste HTTP.

RESERVAS
- reservar.php recebe data_entrada, data_saida e camas[] por POST.
- pagamento.php recebe id_reserva e forma_pagamento por POST.
- minhas_reservas.php lista as reservas do usuário autenticado.
- minhas_reservas.php?cancelar=ID cancela uma reserva pertencente ao usuário logado.

CUIDADOS / LIMITAÇÕES DESTA PRIMEIRA VERSÃO
- O pagamento é apenas um registro demonstrativo com status "aguardando"; não existe integração com o Itaú.
- As datas são tratadas como datas de entrada e saída; a regra de meio-dia será apresentada no front-end.
- A disponibilidade é verificada antes de gravar a reserva. Para evitar concorrência em um sistema real, seria necessário reforçar a operação com transação e bloqueio no banco.
- Os nomes e tipos dos campos seguem a estrutura enviada no prompt. Se seu banco já estiver criado com tipos diferentes, compare antes de importar o SQL.
- O projeto ainda não possui imagens nem interface visual, conforme solicitado: o front-end ficará para uma próxima etapa.

SEGURANÇA
O código foi mantido no nível mais básico solicitado: mysqli_query() e mysqli_fetch_assoc(), sem prepare, bind_param, get_result, mysqli_real_escape_string ou transações.
ATENÇÃO: consultas que juntam diretamente textos digitados pelo usuário podem permitir SQL Injection. Use esta versão apenas em ambiente local e acadêmico. Em um sistema real, seria necessário usar prepared statements.
