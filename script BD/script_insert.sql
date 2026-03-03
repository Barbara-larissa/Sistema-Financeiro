-- COMANDO INSERIR
-- INSERT INTO nome_da_tabela (colunas) VALUES (valores);

INSERT INTO tb_usuario (nome_usuario, email_usuario, senha_usuario, data_cadastro) 
VALUES ('barbara', 'barbara@gmail.com', 'senha123', '2025-02-21');

INSERT INTO tb_usuario (nome_usuario, email_usuario, senha_usuario, data_cadastro) 
VALUES ('ezequiel', 'ezequiel@gmail.com', 'senha321', '2020-02-21');

-- Inserindo categorias vinculadas aos usuários
INSERT INTO tb_categoria (nome_categoria, id_usuario) 
VALUES ('Alimentação', 1);

INSERT INTO tb_categoria (nome_categoria, id_usuario) 
VALUES ('Viagens', 2);
