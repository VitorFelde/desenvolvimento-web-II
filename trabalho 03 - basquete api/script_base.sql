CREATE TABLE timesNba (
    id INTEGER NOT NULL AUTO_INCREMENT,
    nome VARCHAR(70) NOT NULL,
    cidade VARCHAR(70) NOT NULL,
    img VARCHAR(1000) NOT NULL,
    mvp VARCHAR (100) NOT NULL,
    championships INTEGER NOT NULL,
    corPrincipal VARCHAR (100) NOT NULL,
    CONSTRAINT pk_timesNba PRIMARY KEY (id)
);

INSERT INTO timesNba (nome, cidade, img, mvp, championships, corPrincipal) 
VALUES ("Lakers", 
        "Los Angeles",
        "https://upload.wikimedia.org/wikipedia/commons/3/3c/Los_Angeles_Lakers_logo.svg",
        "Lebron James",
        17,
        "Roxo");

INSERT INTO timesNba (nome, cidade, img, mvp, championships, corPrincipal) 
VALUES ("Chicago Bulls",
        "Chicago",
        "https://upload.wikimedia.org/wikipedia/commons/0/00/Logo_of_Chicago_Bulls.svg",
        "Michael Jordan",
        6,
        "Vermelho-Grená");