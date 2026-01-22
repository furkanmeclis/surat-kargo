<?php

namespace FurkanMeclis\SuratKargo\Data;

class DovizliTutar extends ValueEntity
{

    /**
     * @var float $RaporDoviziTutari
     */
    protected $RaporDoviziTutari = null;

    /**
     * @var DovizTuruPointer $IslemDovizTuru
     */
    protected $IslemDovizTuru = null;

    /**
     * @var float $YerelTutar
     */
    protected $YerelTutar = null;

    /**
     * @var float $IslemDoviziTutari
     */
    protected $IslemDoviziTutari = null;

    /**
     * @param EntityReadState $ReadState
     * @param float $RaporDoviziTutari
     * @param float $YerelTutar
     * @param float $IslemDoviziTutari
     */
    public function __construct($ReadState, $RaporDoviziTutari, $YerelTutar, $IslemDoviziTutari)
    {
      parent::__construct($ReadState);
      $this->RaporDoviziTutari = $RaporDoviziTutari;
      $this->YerelTutar = $YerelTutar;
      $this->IslemDoviziTutari = $IslemDoviziTutari;
    }

    /**
     * @return float
     */
    public function getRaporDoviziTutari()
    {
      return $this->RaporDoviziTutari;
    }

    /**
     * @param float $RaporDoviziTutari
     * @return \FurkanMeclis\SuratKargo\Data\DovizliTutar
     */
    public function setRaporDoviziTutari($RaporDoviziTutari)
    {
      $this->RaporDoviziTutari = $RaporDoviziTutari;
      return $this;
    }

    /**
     * @return DovizTuruPointer
     */
    public function getIslemDovizTuru()
    {
      return $this->IslemDovizTuru;
    }

    /**
     * @param DovizTuruPointer $IslemDovizTuru
     * @return \FurkanMeclis\SuratKargo\Data\DovizliTutar
     */
    public function setIslemDovizTuru($IslemDovizTuru)
    {
      $this->IslemDovizTuru = $IslemDovizTuru;
      return $this;
    }

    /**
     * @return float
     */
    public function getYerelTutar()
    {
      return $this->YerelTutar;
    }

    /**
     * @param float $YerelTutar
     * @return \FurkanMeclis\SuratKargo\Data\DovizliTutar
     */
    public function setYerelTutar($YerelTutar)
    {
      $this->YerelTutar = $YerelTutar;
      return $this;
    }

    /**
     * @return float
     */
    public function getIslemDoviziTutari()
    {
      return $this->IslemDoviziTutari;
    }

    /**
     * @param float $IslemDoviziTutari
     * @return \FurkanMeclis\SuratKargo\Data\DovizliTutar
     */
    public function setIslemDoviziTutari($IslemDoviziTutari)
    {
      $this->IslemDoviziTutari = $IslemDoviziTutari;
      return $this;
    }

}
