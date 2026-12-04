-- ==========================================================
-- schema.sql - library database matching the assignment's tables and data
-- Import in phpMyAdmin (Import tab). Drop any older 'library' database first.
-- ==========================================================
DROP DATABASE IF EXISTS library;
CREATE DATABASE library CHARACTER SET utf8mb4;
USE library;

-- Users: each user identified by a unique Username
CREATE TABLE Users (
    Username     VARCHAR(30)  PRIMARY KEY,
    Password     VARCHAR(255) NOT NULL,   -- plain text in sample rows; hashed on first login / registration
    FirstName    VARCHAR(40)  NOT NULL,
    Surname      VARCHAR(40)  NOT NULL,
    AddressLine1 VARCHAR(80)  NOT NULL,
    AddressLine2 VARCHAR(80),
    City         VARCHAR(40)  NOT NULL,
    Telephone    VARCHAR(15),
    Mobile       CHAR(10)     NOT NULL
);

-- Categories: linked to Books by category code
CREATE TABLE Categories (
    CategoryID          CHAR(3) PRIMARY KEY,
    CategoryDescription VARCHAR(40) NOT NULL
);

-- Books: indexed by ISBN. Reserved is 'Y' or 'N'
CREATE TABLE Books (
    ISBN      VARCHAR(13)  PRIMARY KEY,
    BookTitle VARCHAR(120) NOT NULL,
    Author    VARCHAR(80)  NOT NULL,
    Edition   INT,
    Year      INT,
    Category  CHAR(3)      NOT NULL,
    Reserved  CHAR(1)      NOT NULL DEFAULT 'N',
    FOREIGN KEY (Category) REFERENCES Categories(CategoryID)
);

-- Reservations: linked to Books by ISBN and to Users by Username
CREATE TABLE Reservations (
    ISBN         VARCHAR(13) PRIMARY KEY,   -- one reservation per book
    Username     VARCHAR(30) NOT NULL,
    ReservedDate DATE        NOT NULL,
    FOREIGN KEY (ISBN)     REFERENCES Books(ISBN),
    FOREIGN KEY (Username) REFERENCES Users(Username)
);

-- ---------- Data ----------
INSERT INTO Users VALUES
 ('alanjmckenna','t1234s','Alan','McKenna','38 Cranley Road','Fairview','Dublin','9998377','0856625567'),
 ('joecrotty','kj7899','Joseph','Crotty','Apt 5 Clyde Road','Donnybrook','Dublin','8887889','0876654456'),
 ('tommy100','123456','tom','behan','14 hyde road','dalkey','dublin','9983747','0876738782');

INSERT INTO Categories VALUES
 ('001','Health'),('002','Business'),('003','Biography'),('004','Technology'),
 ('005','Travel'),('006','Self-Help'),('007','Cookery'),('008','Fiction');

INSERT INTO Books VALUES
 ('093-403992','Computers in Business','Alicia Oneill',3,1997,'003','N'),
 ('23472-8729','Exploring Peru','Stephanie Birchi',4,2005,'005','N'),
 ('237-34823','Business Strategy','Joe Peppard',2,2002,'002','N'),
 ('23u8-923849','A guide to nutrition','John Thorpe',2,1997,'001','N'),
 ('2983-3494','Cooking for children','Anabelle Sharpe',1,2003,'007','N'),
 ('82n8-308','computers for idiots','Susan O''Neill',5,1998,'004','N'),
 ('9823-23984','My life in picture','Kevin Graham',8,2004,'001','N'),
 ('9823-2403-0','DaVinci Code','Dan Brown',1,2003,'008','N'),
 ('98234-029384','My ranch in Texas','George Bush',1,2005,'001','Y'),
 ('9823-98345','How to cook Italian food','Jamie Oliver',2,2005,'007','Y'),
 ('9823-98487','Optimising your business','Cleo Blair',1,2001,'002','N'),
 ('988745-234','Tara Road','Maeve Binchy',4,2002,'008','N'),
 ('993-004-00','My life in bits','John Smith',1,2001,'001','N'),
 ('9987-0039882','Shooting History','Jon Snow',1,2003,'001','N');

INSERT INTO Reservations VALUES
 ('98234-029384','joecrotty','2008-10-11'),
 ('9823-98345','tommy100','2008-10-11');
