CREATE TABLE /*_*/conlangfonts (
  cf_id          INT AUTO_INCREMENT PRIMARY KEY,
  cf_langname    VARBINARY(255) NOT NULL,
  cf_htmlclass   VARBINARY(255) NOT NULL,
  cf_fontfile    VARBINARY(255) NOT NULL,
  cf_mimetype    VARBINARY(50)  NOT NULL,
  cf_uploaded_by INT,
  cf_uploaded_at BINARY(14)
);
