-- COMANDO PARA CONSULTAR (READ)
select * from tb_usuario;


select * from tb_categoria;

select * from tb_empresa ;

select * from tb_conta;

select* from tb_movimento ;

SELECT COUNT(email_usuario) as contar
FROM tb_usuario
WHERE email_usuario = 'barbarag@hotmail.com'
AND id_usuario != 1;
