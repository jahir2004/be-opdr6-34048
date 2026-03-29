USE jamin_be_opdr4;

CREATE TABLE IF NOT EXISTS ProductEinddatumLevering (
    Id INT PRIMARY KEY,
    ProductId INT NULL,
    EinddatumLevering DATE NULL,
    FOREIGN KEY (ProductId) REFERENCES Product(Id) ON DELETE CASCADE
);

INSERT INTO ProductEinddatumLevering (Id, ProductId, EinddatumLevering) VALUES
(1, 1, '2024-06-01'),
(2, 2, '2024-05-22'),
(3, 3, '2024-05-30'),
(4, 4, '2024-05-12'),
(5, 7, '2024-05-27'),
(6, 10, '2024-05-03'),
(7, 11, '2024-02-09'),
(8, 14, '2024-01-01');

SELECT COUNT(*) as Aantal_Records FROM ProductEinddatumLevering;
