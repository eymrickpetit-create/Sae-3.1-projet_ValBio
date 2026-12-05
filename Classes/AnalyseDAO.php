<?php

class AnalyseDAO extends DAO {

    private const SELECT = "SELECT a.*, p.libelle
                            FROM analyseMed a
                            JOIN prelevement p ON p.NoPrel = a.NoPrel";

    public function getOne(string|int|array $key): Analyse {
        $stmt = $this->pdo->prepare(self::SELECT . " WHERE a.NoAnalyse = ?");
        $stmt->execute(array($key));
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row === false) {
            throw new OutOfBoundsException("Aucune analyse trouvée.");
        }
        return new Analyse($row);
    }

    public function getOneByCode(string|int|array $key): Analyse {
        $stmt = $this->pdo->prepare(self::SELECT . " WHERE a.CodeAnalyse = ?");
        $stmt->execute(array($key));
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row === false) {
            throw new OutOfBoundsException("Aucune analyse trouvée.");
        }
        return new Analyse($row);
    }

    public function getAll(): array {
        $res = array();
        $stmt = $this->pdo->query(self::SELECT . " ORDER BY a.NoAnalyse");
        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row)
            $res[] = new Analyse($row);
        return $res;
    }

    public function insert(object $obj): int {
        $cols = ['NomAnalyse', 'CodeAnalyse', 'Titre1Analyse', 'Titre2Analyse', 'ValAnanlyse', 'NomLettre', 'NoPrel'];
        $params = [];
        foreach ($cols as $c) {
            $params[$c] = $obj->getFields()[$c] ?? null;
        }

        $stmt = $this->pdo->prepare("INSERT INTO analyseMed (NomAnalyse, CodeAnalyse, Titre1Analyse, Titre2Analyse, ValAnanlyse, NomLettre, NoPrel)
            VALUES (:NomAnalyse, :CodeAnalyse, :Titre1Analyse, :Titre2Analyse, :ValAnanlyse, :NomLettre, :NoPrel)");
        $stmt->execute($params);
        return 0;
    }

    public function update(object $obj): int {
        // paramètres listés explicitement : on n'envoie pas "libelle" (colonne de jointure)
        $cols = ['NoAnalyse', 'NomAnalyse', 'CodeAnalyse', 'Titre1Analyse', 'Titre2Analyse', 'ValAnanlyse', 'NomLettre', 'NoPrel'];
        $params = [];
        foreach ($cols as $c) {
            $params[$c] = $obj->getFields()[$c] ?? null;
        }

        $stmt = $this->pdo->prepare("UPDATE analyseMed SET
            NomAnalyse=:NomAnalyse, CodeAnalyse=:CodeAnalyse, Titre1Analyse=:Titre1Analyse, Titre2Analyse=:Titre2Analyse,
            ValAnanlyse=:ValAnanlyse, NomLettre=:NomLettre, NoPrel=:NoPrel
            WHERE NoAnalyse=:NoAnalyse");
        $stmt->execute($params);
        return 0;
    }

    /**
     * Lève une PDOException si l'analyse est utilisée dans un examen
     * (table contenir : ON DELETE RESTRICT).
     */
    public function delete(object $obj): int {
        $stmt = $this->pdo->prepare("DELETE FROM analyseMed WHERE NoAnalyse=?");
        if (!$stmt->execute(array($obj->NoAnalyse))) {
            throw new PDOException("Suppression impossible");
        }
        return 0;
    }

    /** Pour les listes déroulantes des formulaires. */
    public function getLettres(): array {
        return $this->pdo->query("SELECT NomLettre FROM lettreTarif ORDER BY NomLettre")
                         ->fetchAll(PDO::FETCH_COLUMN);
    }

    public function getPrelevements(): array {
        return $this->pdo->query("SELECT NoPrel, libelle FROM prelevement ORDER BY libelle")
                         ->fetchAll(PDO::FETCH_ASSOC);
    }
}
