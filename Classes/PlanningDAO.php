<?php
// À placer dans le dossier Classes/ (chargé par l'autoload)

class PlanningDAO
{
    // $pdo = ce que renvoie Bd::getInstance() (on suppose un objet PDO)
    public function __construct(private PDO $pdo)
    {
    }

    /** Liste des chercheurs (pour le menu déroulant de l'admin) */
    public function getChercheurs(): array
    {
        return $this->pdo
            ->query('SELECT NoChercheur, NomCher FROM chercheur ORDER BY NomCher')
            ->fetchAll(PDO::FETCH_ASSOC);
    }

    /** Analyses affectées à un chercheur pour une journée */
    public function getAnalyses(int $idChercheur, string $date): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT a.NomAnalyse, e.NoExamen, pa.NomPa, pa.PrenomPa
             FROM planning p
             JOIN analyseMed a ON a.NoAnalyse = p.NoAnalyse
             JOIN examen e     ON e.NoExamen = p.NoExamen
             JOIN patient pa   ON pa.identifiantPa = e.identifiantPa
             WHERE p.NoChercheur = :id AND p.DatePlanning = :date
             ORDER BY p.NoPlanning'
        );
        $stmt->execute(['id' => $idChercheur, 'date' => $date]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}