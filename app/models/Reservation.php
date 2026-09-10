<?php

class Reservation
{
    private $id;
    private $user_id;
    private $room_id;
    private $date_reservation;
    private $heure_debut;
    private $heure_fin;
    private $motif;
    private $statut;

    public function __construct(
        $id = null,
        $user_id = null,
        $room_id = null,
        $date_reservation = "",
        $heure_debut = "",
        $heure_fin = "",
        $motif = "",
        $statut = "en_attente"
    ) {
        $this->id = $id;
        $this->user_id = $user_id;
        $this->room_id = $room_id;
        $this->date_reservation = $date_reservation;
        $this->heure_debut = $heure_debut;
        $this->heure_fin = $heure_fin;
        $this->motif = $motif;
        $this->statut = $statut;
    }

    public function getId() { return $this->id; }
    public function getUserId() { return $this->user_id; }
    public function getRoomId() { return $this->room_id; }
    public function getDateReservation() { return $this->date_reservation; }
    public function getHeureDebut() { return $this->heure_debut; }
    public function getHeureFin() { return $this->heure_fin; }
    public function getMotif() { return $this->motif; }
    public function getStatut() { return $this->statut; }

    public function setUserId($user_id) { $this->user_id = $user_id; }
    public function setRoomId($room_id) { $this->room_id = $room_id; }
    public function setDateReservation($date_reservation) { $this->date_reservation = $date_reservation; }
    public function setHeureDebut($heure_debut) { $this->heure_debut = $heure_debut; }
    public function setHeureFin($heure_fin) { $this->heure_fin = $heure_fin; }
    public function setMotif($motif) { $this->motif = $motif; }
    public function setStatut($statut) { $this->statut = $statut; }
}