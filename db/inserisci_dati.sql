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
  (`tipo`, `titolo`, `autore`, `descrizione`, `immagine`, `prezzo`, `nuovo_prezzo`, `dataInserimento`, `venditore`)
VALUES
  ('libro', 'Onyx Storm', 'Rebecca Yarros',
   'Lorem ipsum dolor sit amet, consectetur adipiscing elit',
   'img/a2b17204-7a8b-4319-88c1-497ffad67192.webp', 15.00, 12.00, '2024-10-02 00:00:00', @utente_id);
SET @onyx_id = LAST_INSERT_ID();

INSERT INTO `oggetto`
  (`tipo`, `titolo`, `autore`, `descrizione`, `immagine`, `prezzo`, `venditore`)
VALUES
  ('libro', 'Fourth Wing', 'Rebecca Yarros',
   'Lorem ipsum dolor sit amet, consectetur adipiscing elit',
   'img/f3af7799-f885-4c78-9ed9-ae32960dcb19.webp', 12.00, @utente_id);
  SET @fourth_id = LAST_INSERT_ID();

INSERT INTO `oggetto_ha_categoria` (`oggetto`, `categoria`)
VALUES (@onyx_id, @categoria_id),
       (@fourth_id, @categoria_id);

INSERT INTO `immagine_oggetto` (`oggetto`, `percorso`, `ordine`) VALUES
  (@onyx_id, 'img/a2b17204-7a8b-4319-88c1-497ffad67192.webp', 1),
  (@onyx_id, 'img/text_img_1.svg', 2),
  (@onyx_id, 'img/test_image_2.svg', 3),
  (@onyx_id, 'img/test_image_3.svg', 4),
  (@fourth_id, 'img/f3af7799-f885-4c78-9ed9-ae32960dcb19.webp', 1),
  (@fourth_id, 'img/text_img_1.svg', 2),
  (@fourth_id, 'img/test_image_2.svg', 3),
  (@fourth_id, 'img/test_image_3.svg', 4);
