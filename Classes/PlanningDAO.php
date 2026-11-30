<?php
// À placer dans le dossier Classes/ (chargé par l'autoload)

class PlanningDAO extends DAO{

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

    public function getOne(string|int|array $key): Planning {
        $stmt = $this->pdo->prepare("SELECT * FROM planning WHERE NoPlanning = ?");
        $stmt->execute(array($key));
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row === false) {
            throw new OutOfBoundsException('Planning introuvable');
        }
        return new Planning($row);
    }

    public function getAll(): array {
        $res = array();
        $stmt = $this->pdo->query("SELECT * FROM planning ORDER BY DatePlanning, NoPlanning");
        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row)
            $res[] = new Planning($row);
        return $res;
    }

    public function insert(object $obj): int {
        // rempli params avec les champs ou null si non definis
        $cols = ['NoChercheur', 'NoExamen', 'NoAnalyse', 'DatePlanning'];
        $params = [];
        foreach ($cols as $c) {
            $params[$c] = $obj->getFields()[$c] ?? null;
        }
        $stmt = $this->pdo->prepare("INSERT INTO planning (NoChercheur, NoExamen, NoAnalyse, DatePlanning)
        VALUES (:NoChercheur, :NoExamen, :NoAnalyse, :DatePlanning)");
        $res = $stmt->execute($params);
        return 0;
    }

    public function update(object $obj): int {
        $stmt = $this->pdo->prepare("UPDATE planning SET 
        NoChercheur=:NoChercheur, NoExamen=:NoExamen, NoAnalyse=:NoAnalyse, DatePlanning=:DatePlanning
        WHERE NoPlanning=:NoPlanning");
        $res = $stmt->execute($obj->getFields());
        return 0;
    }

    public function delete(object $obj): int {
        $stmt = $this->pdo->prepare("DELETE FROM planning WHERE NoPlanning=?");
        $res = $stmt->execute(array($obj->NoPlanning));
        return 0;
    }
}