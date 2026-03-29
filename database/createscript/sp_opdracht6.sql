-- ========================================
-- Stored Procedures voor BE-opdracht-6
-- Producten uit het assortiment verwijderen
-- ========================================

USE jamin_be_opdr4;

-- -------------------------------------------
-- Alle producten die uit het assortiment gaan
-- gesorteerd op EinddatumLevering aflopend
-- -------------------------------------------
DROP PROCEDURE IF EXISTS sp_GetProductenUitAssortiment;

DELIMITER $$
CREATE PROCEDURE sp_GetProductenUitAssortiment()
BEGIN
    SELECT
        p.Id,
        p.Naam,
        p.Barcode,
        pel.EinddatumLevering
    FROM Product p
    INNER JOIN ProductEinddatumLevering pel ON p.Id = pel.ProductId
    INNER JOIN ProductPerLeverancier ppl ON p.Id = ppl.ProductId
    GROUP BY p.Id, p.Naam, p.Barcode, pel.EinddatumLevering
    ORDER BY pel.EinddatumLevering DESC;
END$$
DELIMITER ;

-- -------------------------------------------
-- Producten uit assortiment gefilterd op periode
-- gesorteerd op EinddatumLevering aflopend
-- -------------------------------------------
DROP PROCEDURE IF EXISTS sp_GetProductenUitAssortimentByPeriod;

DELIMITER $$
CREATE PROCEDURE sp_GetProductenUitAssortimentByPeriod(
    IN startDatum DATE,
    IN eindDatum  DATE
)
BEGIN
    SELECT
        p.Id,
        p.Naam,
        p.Barcode,
        pel.EinddatumLevering
    FROM Product p
    INNER JOIN ProductEinddatumLevering pel ON p.Id = pel.ProductId
    INNER JOIN ProductPerLeverancier ppl ON p.Id = ppl.ProductId
    WHERE pel.EinddatumLevering BETWEEN startDatum AND eindDatum
    GROUP BY p.Id, p.Naam, p.Barcode, pel.EinddatumLevering
    ORDER BY pel.EinddatumLevering DESC;
END$$
DELIMITER ;
