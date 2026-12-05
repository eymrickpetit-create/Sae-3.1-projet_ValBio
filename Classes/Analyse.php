<?php
class Analyse extends TableObject {

    public function getNo(): string { return (string)$this->NoAnalyse; }
    public function getNom(): string { return (string)$this->NomAnalyse; }
    public function getCode(): string { return (string)$this->CodeAnalyse; }
    public function getTitre1(): string { return (string)$this->Titre1Analyse; }
    public function getTitre2(): string { return (string)($this->getFields()['Titre2Analyse'] ?? ''); }
    public function getVal(): string { return (string)$this->ValAnanlyse; }   // orthographe identique à la colonne SQL
    public function getLettre(): string { return (string)$this->NomLettre; }
    public function getNoPrel(): string { return (string)$this->NoPrel; }

    public static function creerFirst(string $nom, int $code, string $titre1, string $titre2, int $val, string $lettre, int $noPrel): self {
        $donnees = [
            'NomAnalyse'    => $nom,
            'CodeAnalyse'   => $code,
            'Titre1Analyse' => $titre1,
            'Titre2Analyse' => $titre2 === '' ? null : $titre2,
            'ValAnanlyse'   => $val,
            'NomLettre'     => $lettre,
            'NoPrel'        => $noPrel
        ];

        return new self($donnees);
    }
}
