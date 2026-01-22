<?php

namespace FurkanMeclis\SuratKargo\Data;

class NesneGrubu extends ValueEntity
{

    /**
     * @var GrupPointer $OzelGrup
     */
    protected $OzelGrup = null;

    /**
     * @var GrupPointer $GenelGrup
     */
    protected $GenelGrup = null;

    /**
     * @var GrupPointer $TicariIslemGrubu
     */
    protected $TicariIslemGrubu = null;

    /**
     * @var GrupPointer $EkGrup1
     */
    protected $EkGrup1 = null;

    /**
     * @var GrupPointer $EkGrup2
     */
    protected $EkGrup2 = null;

    /**
     * @var GrupPointer $EkGrup3
     */
    protected $EkGrup3 = null;

    /**
     * @var GrupPointer $EkGrup4
     */
    protected $EkGrup4 = null;

    /**
     * @var GrupPointer $EkGrup5
     */
    protected $EkGrup5 = null;

    /**
     * @param EntityReadState $ReadState
     */
    public function __construct($ReadState)
    {
      parent::__construct($ReadState);
    }

    /**
     * @return GrupPointer
     */
    public function getOzelGrup()
    {
      return $this->OzelGrup;
    }

    /**
     * @param GrupPointer $OzelGrup
     * @return \FurkanMeclis\SuratKargo\Data\NesneGrubu
     */
    public function setOzelGrup($OzelGrup)
    {
      $this->OzelGrup = $OzelGrup;
      return $this;
    }

    /**
     * @return GrupPointer
     */
    public function getGenelGrup()
    {
      return $this->GenelGrup;
    }

    /**
     * @param GrupPointer $GenelGrup
     * @return \FurkanMeclis\SuratKargo\Data\NesneGrubu
     */
    public function setGenelGrup($GenelGrup)
    {
      $this->GenelGrup = $GenelGrup;
      return $this;
    }

    /**
     * @return GrupPointer
     */
    public function getTicariIslemGrubu()
    {
      return $this->TicariIslemGrubu;
    }

    /**
     * @param GrupPointer $TicariIslemGrubu
     * @return \FurkanMeclis\SuratKargo\Data\NesneGrubu
     */
    public function setTicariIslemGrubu($TicariIslemGrubu)
    {
      $this->TicariIslemGrubu = $TicariIslemGrubu;
      return $this;
    }

    /**
     * @return GrupPointer
     */
    public function getEkGrup1()
    {
      return $this->EkGrup1;
    }

    /**
     * @param GrupPointer $EkGrup1
     * @return \FurkanMeclis\SuratKargo\Data\NesneGrubu
     */
    public function setEkGrup1($EkGrup1)
    {
      $this->EkGrup1 = $EkGrup1;
      return $this;
    }

    /**
     * @return GrupPointer
     */
    public function getEkGrup2()
    {
      return $this->EkGrup2;
    }

    /**
     * @param GrupPointer $EkGrup2
     * @return \FurkanMeclis\SuratKargo\Data\NesneGrubu
     */
    public function setEkGrup2($EkGrup2)
    {
      $this->EkGrup2 = $EkGrup2;
      return $this;
    }

    /**
     * @return GrupPointer
     */
    public function getEkGrup3()
    {
      return $this->EkGrup3;
    }

    /**
     * @param GrupPointer $EkGrup3
     * @return \FurkanMeclis\SuratKargo\Data\NesneGrubu
     */
    public function setEkGrup3($EkGrup3)
    {
      $this->EkGrup3 = $EkGrup3;
      return $this;
    }

    /**
     * @return GrupPointer
     */
    public function getEkGrup4()
    {
      return $this->EkGrup4;
    }

    /**
     * @param GrupPointer $EkGrup4
     * @return \FurkanMeclis\SuratKargo\Data\NesneGrubu
     */
    public function setEkGrup4($EkGrup4)
    {
      $this->EkGrup4 = $EkGrup4;
      return $this;
    }

    /**
     * @return GrupPointer
     */
    public function getEkGrup5()
    {
      return $this->EkGrup5;
    }

    /**
     * @param GrupPointer $EkGrup5
     * @return \FurkanMeclis\SuratKargo\Data\NesneGrubu
     */
    public function setEkGrup5($EkGrup5)
    {
      $this->EkGrup5 = $EkGrup5;
      return $this;
    }

}
