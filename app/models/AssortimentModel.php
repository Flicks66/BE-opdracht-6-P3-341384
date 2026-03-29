<?php

require_once __DIR__ . '/../core/Database.php';

class AssortimentModel
{
    private PDO $db;

    public function __construct()
    {
        // Databaseverbinding ophalen
        $this->db = Database::getInstance()->getConnection();
    }

    // Overzicht van producten die uit assortiment gaan
    public function getOverzicht(string $startdatum, string $einddatum, int $limit = 4, int $offset = 0): array
    {
        $stmt = $this->db->prepare("
            CALL sp_OverzichtProductenUitAssortiment(:startdatum, :einddatum, :limiet, :offset)
        ");

        $stmt->bindValue(':startdatum', $startdatum);
        $stmt->bindValue(':einddatum', $einddatum);
        $stmt->bindValue(':limiet', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

        $stmt->execute();
        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Cursor sluiten na stored procedure
        $stmt->closeCursor();

        return $result;
    }

    // Aantal records voor pagination
    public function getOverzichtCount(string $startdatum, string $einddatum): int
    {
        $stmt = $this->db->prepare("
            CALL sp_OverzichtProductenUitAssortimentCount(:startdatum, :einddatum)
        ");

        $stmt->bindValue(':startdatum', $startdatum);
        $stmt->bindValue(':einddatum', $einddatum);

        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        $stmt->closeCursor();

        return (int)($result['TotaalRecords'] ?? 0);
    }

    // Productdetail voor verwijderpagina
    public function getProductDetail(int $productId): ?array
    {
        $stmt = $this->db->prepare("
            CALL sp_ProductDetailUitAssortiment(:productId)
        ");

        $stmt->bindValue(':productId', $productId, PDO::PARAM_INT);
        $stmt->execute();

        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        $stmt->closeCursor();

        return $result ?: null;
    }

    // Soft delete via stored procedure
    public function verwijderProduct(int $productId): void
    {
        $stmt = $this->db->prepare("
            CALL sp_VerwijderProductUitAssortiment(:productId)
        ");

        $stmt->bindValue(':productId', $productId, PDO::PARAM_INT);
        $stmt->execute();
        $stmt->closeCursor();
    }
}