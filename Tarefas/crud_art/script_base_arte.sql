/*
Modelo de base de dados inicial para a implementação do CRUD Art (obras de arte)
*/

/* TABELA obras_arte */
CREATE TABLE obras_arte (
  id int AUTO_INCREMENT NOT NULL,
  titulo varchar(150) NULL,
  tipo_arte varchar(20) NULL,           /* quadro, escultura, arte_rua, outro */
  nome_autor varchar(150) NULL,
  data_publicacao varchar(60) NULL,     /* texto livre: aceita datas incertas, séculos, "c. 1200 a.C." etc */
  periodo_historico varchar(30) NULL,   /* pre_historica, antiga, medieval, renascentista, barroco_rococo,
                                            neoclassico_romantismo, realismo_moderna, contemporanea, nao_sei */
  link_imagem varchar(500) NULL,        /* opcional: link da imagem da obra */
  descricao varchar(1500) NULL,         /* opcional: textinho de até 150 palavras descrevendo a obra */
  nao_sei_informacoes varchar(1) NOT NULL DEFAULT 'N', /* S=Sim (só foto+descrição), N=Não (cadastro completo) */
  CONSTRAINT pk_obras_arte PRIMARY KEY (id)
);

/* Exemplos de INSERTs (opcional) */
INSERT INTO obras_arte 
    (titulo, tipo_arte, nome_autor, data_publicacao, periodo_historico, link_imagem, descricao, nao_sei_informacoes)
VALUES 
    ('Mona Lisa', 'quadro', 'Leonardo da Vinci', 'c. 1503-1506', 'renascentista', NULL, NULL, 'N');

INSERT INTO obras_arte 
    (titulo, tipo_arte, nome_autor, data_publicacao, periodo_historico, link_imagem, descricao, nao_sei_informacoes)
VALUES 
    ('O Pensador', 'escultura', 'Auguste Rodin', '1904', 'realismo_moderna', NULL, NULL, 'N');
