<?php

namespace FurkanMeclis\SuratKargo\Data;

class Adres extends ValueEntity
{

    /**
     * @var IlcePointer $Ilcesi
     */
    protected $Ilcesi = null;

    /**
     * @var IlPointer $Ili
     */
    protected $Ili = null;

    /**
     * @var UlkePointer $Ulkesi
     */
    protected $Ulkesi = null;

    /**
     * @var string $AdresSatiri
     */
    protected $AdresSatiri = null;

    /**
     * @var string $Mahalle
     */
    protected $Mahalle = null;

    /**
     * @var string $Semt
     */
    protected $Semt = null;

    /**
     * @var string $PostaKodu
     */
    protected $PostaKodu = null;

    /**
     * @var string $BinaNo
     */
    protected $BinaNo = null;

    /**
     * @var string $Sokak
     */
    protected $Sokak = null;

    /**
     * @var string $Cadde
     */
    protected $Cadde = null;

    /**
     * @param EntityReadState $ReadState
     */
    public function __construct($ReadState)
    {
      parent::__construct($ReadState);
    }

    /**
     * @return IlcePointer
     */
    public function getIlcesi()
    {
      return $this->Ilcesi;
    }

    /**
     * @param IlcePointer $Ilcesi
     * @return \FurkanMeclis\SuratKargo\Data\Adres
     */
    public function setIlcesi($Ilcesi)
    {
      $this->Ilcesi = $Ilcesi;
      return $this;
    }

    /**
     * @return IlPointer
     */
    public function getIli()
    {
      return $this->Ili;
    }

    /**
     * @param IlPointer $Ili
     * @return \FurkanMeclis\SuratKargo\Data\Adres
     */
    public function setIli($Ili)
    {
      $this->Ili = $Ili;
      return $this;
    }

    /**
     * @return UlkePointer
     */
    public function getUlkesi()
    {
      return $this->Ulkesi;
    }

    /**
     * @param UlkePointer $Ulkesi
     * @return \FurkanMeclis\SuratKargo\Data\Adres
     */
    public function setUlkesi($Ulkesi)
    {
      $this->Ulkesi = $Ulkesi;
      return $this;
    }

    /**
     * @return string
     */
    public function getAdresSatiri()
    {
      return $this->AdresSatiri;
    }

    /**
     * @param string $AdresSatiri
     * @return \FurkanMeclis\SuratKargo\Data\Adres
     */
    public function setAdresSatiri($AdresSatiri)
    {
      $this->AdresSatiri = $AdresSatiri;
      return $this;
    }

    /**
     * @return string
     */
    public function getMahalle()
    {
      return $this->Mahalle;
    }

    /**
     * @param string $Mahalle
     * @return \FurkanMeclis\SuratKargo\Data\Adres
     */
    public function setMahalle($Mahalle)
    {
      $this->Mahalle = $Mahalle;
      return $this;
    }

    /**
     * @return string
     */
    public function getSemt()
    {
      return $this->Semt;
    }

    /**
     * @param string $Semt
     * @return \FurkanMeclis\SuratKargo\Data\Adres
     */
    public function setSemt($Semt)
    {
      $this->Semt = $Semt;
      return $this;
    }

    /**
     * @return string
     */
    public function getPostaKodu()
    {
      return $this->PostaKodu;
    }

    /**
     * @param string $PostaKodu
     * @return \FurkanMeclis\SuratKargo\Data\Adres
     */
    public function setPostaKodu($PostaKodu)
    {
      $this->PostaKodu = $PostaKodu;
      return $this;
    }

    /**
     * @return string
     */
    public function getBinaNo()
    {
      return $this->BinaNo;
    }

    /**
     * @param string $BinaNo
     * @return \FurkanMeclis\SuratKargo\Data\Adres
     */
    public function setBinaNo($BinaNo)
    {
      $this->BinaNo = $BinaNo;
      return $this;
    }

    /**
     * @return string
     */
    public function getSokak()
    {
      return $this->Sokak;
    }

    /**
     * @param string $Sokak
     * @return \FurkanMeclis\SuratKargo\Data\Adres
     */
    public function setSokak($Sokak)
    {
      $this->Sokak = $Sokak;
      return $this;
    }

    /**
     * @return string
     */
    public function getCadde()
    {
      return $this->Cadde;
    }

    /**
     * @param string $Cadde
     * @return \FurkanMeclis\SuratKargo\Data\Adres
     */
    public function setCadde($Cadde)
    {
      $this->Cadde = $Cadde;
      return $this;
    }

}
