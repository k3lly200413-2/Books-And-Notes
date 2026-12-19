USE `books_and_notes`;

INSERT INTO `utente`
  (`username`, `email`, `password`, `nome`, `cognome`, `immagine`, `attivo`, `universita`, `facolta`, `anno`)
VALUES
  ('SomeUsername', 'generic@email.com', '$2y$12$KRTGulS3XC3w6fNltABhLe0dLdtq5ItFurkYu4puAdRj0cmZW0weO', 'Gino', 'Pagino',
   'img/gino_pagino.png', 1, 'Università di Bologna', 'Scienze e Ingegneria Informatica', 3);
SET @utente_id = LAST_INSERT_ID();

INSERT INTO `categoria` (`nomecategoria`) VALUES ('Shmut');
SET @categoria_id = LAST_INSERT_ID();

INSERT INTO `oggetto`
  (`tipo`, `titolo`, `autore`, `descrizione`, `immagine`, `prezzo`, `dataInserimento`, `venditore`)
VALUES
  ('libro', 'Onyx Storm', 'Rebecca Yarros',
   'Lorem ipsum dolor sit amet, consectetur adipiscing elit',
   'img/a2b17204-7a8b-4319-88c1-497ffad67192.webp', 15.00, '2024-10-02 00:00:00', @utente_id);
SET @oggetto_id = LAST_INSERT_ID();

INSERT INTO `oggetto_ha_categoria` (`oggetto`, `categoria`)
VALUES (@oggetto_id, @categoria_id);
