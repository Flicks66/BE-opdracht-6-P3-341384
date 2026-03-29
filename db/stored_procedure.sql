USE jamin_opdracht6;

DROP PROCEDURE IF EXISTS sp_OverzichtProductenUitAssortiment;
DROP PROCEDURE IF EXISTS sp_OverzichtProductenUitAssortimentCount;
DROP PROCEDURE IF EXISTS sp_ProductDetailUitAssortiment;
DROP PROCEDURE IF EXISTS sp_VerwijderProductUitAssortiment;

DELIMITER $$

-- Overzicht met filter op einddatum + pagination
CREATE PROCEDURE sp_OverzichtProductenUitAssortiment(
    IN p_startdatum DATE,
    IN p_einddatum DATE,
    IN p_limit INT,
    IN p_offset INT
)
BEGIN
    SELECT
        p.Id AS ProductId,
        l.Naam AS LeverancierNaam,
        l.ContactPersoon,
        c.Stad,
        p.Naam AS ProductNaam,
        pel.EinddatumLevering
    FROM Product p
    INNER JOIN ProductEinddatumLevering pel
        ON p.Id = pel.ProductId
    INNER JOIN ProductPerLeverancier ppl
        ON p.Id = ppl.ProductId
    INNER JOIN Leverancier l
        ON ppl.LeverancierId = l.Id
    LEFT JOIN Contact c
        ON l.ContactId = c.Id
    WHERE pel.EinddatumLevering BETWEEN p_startdatum AND p_einddatum
      AND p.IsActief = b'1'
      AND pel.IsActief = b'1'
      AND ppl.IsActief = b'1'
      AND l.IsActief = b'1'
    GROUP BY
        p.Id,
        l.Naam,
        l.ContactPersoon,
        c.Stad,
        p.Naam,
        pel.EinddatumLevering
    ORDER BY pel.EinddatumLevering DESC
    LIMIT p_limit OFFSET p_offset;
END $$

-- Aantal records voor pagination
CREATE PROCEDURE sp_OverzichtProductenUitAssortimentCount(
    IN p_startdatum DATE,
    IN p_einddatum DATE
)
BEGIN
    SELECT COUNT(*) AS TotaalRecords
    FROM ProductEinddatumLevering pel
    INNER JOIN Product p
        ON pel.ProductId = p.Id
    WHERE pel.EinddatumLevering BETWEEN p_startdatum AND p_einddatum
      AND p.IsActief = b'1'
      AND pel.IsActief = b'1';
END $$

-- Detailpagina van product
CREATE PROCEDURE sp_ProductDetailUitAssortiment(
    IN p_productId INT
)
BEGIN
    SELECT
        p.Id AS ProductId,
        p.Naam AS ProductNaam,
        p.Barcode,
        pel.EinddatumLevering,

        CASE WHEN EXISTS (
            SELECT 1
            FROM ProductPerAllergeen ppa
            WHERE ppa.ProductId = p.Id AND ppa.AllergeenId = 1 AND ppa.IsActief = b'1'
        ) THEN 'Ja' ELSE 'Nee' END AS BevatGluten,

        CASE WHEN EXISTS (
            SELECT 1
            FROM ProductPerAllergeen ppa
            WHERE ppa.ProductId = p.Id AND ppa.AllergeenId = 2 AND ppa.IsActief = b'1'
        ) THEN 'Ja' ELSE 'Nee' END AS BevatGelatine,

        CASE WHEN EXISTS (
            SELECT 1
            FROM ProductPerAllergeen ppa
            WHERE ppa.ProductId = p.Id AND ppa.AllergeenId = 3 AND ppa.IsActief = b'1'
        ) THEN 'Ja' ELSE 'Nee' END AS BevatAZOKleurstof,

        CASE WHEN EXISTS (
            SELECT 1
            FROM ProductPerAllergeen ppa
            WHERE ppa.ProductId = p.Id AND ppa.AllergeenId = 4 AND ppa.IsActief = b'1'
        ) THEN 'Ja' ELSE 'Nee' END AS BevatLactose,

        CASE WHEN EXISTS (
            SELECT 1
            FROM ProductPerAllergeen ppa
            WHERE ppa.ProductId = p.Id AND ppa.AllergeenId = 5 AND ppa.IsActief = b'1'
        ) THEN 'Ja' ELSE 'Nee' END AS BevatSoja

    FROM Product p
    INNER JOIN ProductEinddatumLevering pel
        ON p.Id = pel.ProductId
    WHERE p.Id = p_productId
      AND p.IsActief = b'1'
      AND pel.IsActief = b'1'
    LIMIT 1;
END $$

-- Product verwijderen = soft delete
CREATE PROCEDURE sp_VerwijderProductUitAssortiment(
    IN p_productId INT
)
BEGIN
    UPDATE Product
    SET IsActief = b'0'
    WHERE Id = p_productId;
END $$

DELIMITER ;