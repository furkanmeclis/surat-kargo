<?php

namespace FurkanMeclis\SuratKargo\Data;

class HesapGrubu extends ValueEntity
{

    /**
     * @var HesapTuruPointer $Turu
     */
    protected $Turu = null;

    /**
     * @var HesapGrubuTanimiPointer $Grup1
     */
    protected $Grup1 = null;

    /**
     * @var HesapGrubuTanimiPointer $Grup2
     */
    protected $Grup2 = null;

    /**
     * @var HesapGrubuTanimiPointer $Grup3
     */
    protected $Grup3 = null;

    /**
     * @var HesapGrubuTanimiPointer $Grup4
     */
    protected $Grup4 = null;

    /**
     * @var HesapGrubuTanimiPointer $Grup5
     */
    protected $Grup5 = null;

    /**
     * @var HesapGrubuTanimiPointer $Grup6
     */
    protected $Grup6 = null;

    /**
     * @var HesapGrubuTanimiPointer $Grup7
     */
    protected $Grup7 = null;

    /**
     * @var HesapGrubuTanimiPointer $Grup8
     */
    protected $Grup8 = null;

    /**
     * @var HesapGrubuTanimiPointer $Grup9
     */
    protected $Grup9 = null;

    /**
     * @var HesapGrubuTanimiPointer $Grup10
     */
    protected $Grup10 = null;

    /**
     * @param EntityReadState $ReadState
     */
    public function __construct($ReadState)
    {
      parent::__construct($ReadState);
    }

    /**
     * @return HesapTuruPointer
     */
    public function getTuru()
    {
      return $this->Turu;
    }

    /**
     * @param HesapTuruPointer $Turu
     * @return \FurkanMeclis\SuratKargo\Data\HesapGrubu
     */
    public function setTuru($Turu)
    {
      $this->Turu = $Turu;
      return $this;
    }

    /**
     * @return HesapGrubuTanimiPointer
     */
    public function getGrup1()
    {
      return $this->Grup1;
    }

    /**
     * @param HesapGrubuTanimiPointer $Grup1
     * @return \FurkanMeclis\SuratKargo\Data\HesapGrubu
     */
    public function setGrup1($Grup1)
    {
      $this->Grup1 = $Grup1;
      return $this;
    }

    /**
     * @return HesapGrubuTanimiPointer
     */
    public function getGrup2()
    {
      return $this->Grup2;
    }

    /**
     * @param HesapGrubuTanimiPointer $Grup2
     * @return \FurkanMeclis\SuratKargo\Data\HesapGrubu
     */
    public function setGrup2($Grup2)
    {
      $this->Grup2 = $Grup2;
      return $this;
    }

    /**
     * @return HesapGrubuTanimiPointer
     */
    public function getGrup3()
    {
      return $this->Grup3;
    }

    /**
     * @param HesapGrubuTanimiPointer $Grup3
     * @return \FurkanMeclis\SuratKargo\Data\HesapGrubu
     */
    public function setGrup3($Grup3)
    {
      $this->Grup3 = $Grup3;
      return $this;
    }

    /**
     * @return HesapGrubuTanimiPointer
     */
    public function getGrup4()
    {
      return $this->Grup4;
    }

    /**
     * @param HesapGrubuTanimiPointer $Grup4
     * @return \FurkanMeclis\SuratKargo\Data\HesapGrubu
     */
    public function setGrup4($Grup4)
    {
      $this->Grup4 = $Grup4;
      return $this;
    }

    /**
     * @return HesapGrubuTanimiPointer
     */
    public function getGrup5()
    {
      return $this->Grup5;
    }

    /**
     * @param HesapGrubuTanimiPointer $Grup5
     * @return \FurkanMeclis\SuratKargo\Data\HesapGrubu
     */
    public function setGrup5($Grup5)
    {
      $this->Grup5 = $Grup5;
      return $this;
    }

    /**
     * @return HesapGrubuTanimiPointer
     */
    public function getGrup6()
    {
      return $this->Grup6;
    }

    /**
     * @param HesapGrubuTanimiPointer $Grup6
     * @return \FurkanMeclis\SuratKargo\Data\HesapGrubu
     */
    public function setGrup6($Grup6)
    {
      $this->Grup6 = $Grup6;
      return $this;
    }

    /**
     * @return HesapGrubuTanimiPointer
     */
    public function getGrup7()
    {
      return $this->Grup7;
    }

    /**
     * @param HesapGrubuTanimiPointer $Grup7
     * @return \FurkanMeclis\SuratKargo\Data\HesapGrubu
     */
    public function setGrup7($Grup7)
    {
      $this->Grup7 = $Grup7;
      return $this;
    }

    /**
     * @return HesapGrubuTanimiPointer
     */
    public function getGrup8()
    {
      return $this->Grup8;
    }

    /**
     * @param HesapGrubuTanimiPointer $Grup8
     * @return \FurkanMeclis\SuratKargo\Data\HesapGrubu
     */
    public function setGrup8($Grup8)
    {
      $this->Grup8 = $Grup8;
      return $this;
    }

    /**
     * @return HesapGrubuTanimiPointer
     */
    public function getGrup9()
    {
      return $this->Grup9;
    }

    /**
     * @param HesapGrubuTanimiPointer $Grup9
     * @return \FurkanMeclis\SuratKargo\Data\HesapGrubu
     */
    public function setGrup9($Grup9)
    {
      $this->Grup9 = $Grup9;
      return $this;
    }

    /**
     * @return HesapGrubuTanimiPointer
     */
    public function getGrup10()
    {
      return $this->Grup10;
    }

    /**
     * @param HesapGrubuTanimiPointer $Grup10
     * @return \FurkanMeclis\SuratKargo\Data\HesapGrubu
     */
    public function setGrup10($Grup10)
    {
      $this->Grup10 = $Grup10;
      return $this;
    }

}
