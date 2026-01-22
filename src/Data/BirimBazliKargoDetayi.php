<?php

namespace FurkanMeclis\SuratKargo\Data;

class BirimBazliKargoDetayi
{

    /**
     * @var string $BasTar
     */
    protected $BasTar = null;

    /**
     * @var string $BitTar
     */
    protected $BitTar = null;

    /**
     * @var string $Birim
     */
    protected $Birim = null;

    /**
     * @param string $BasTar
     * @param string $BitTar
     * @param string $Birim
     */
    public function __construct($BasTar, $BitTar, $Birim)
    {
      $this->BasTar = $BasTar;
      $this->BitTar = $BitTar;
      $this->Birim = $Birim;
    }

    /**
     * @return string
     */
    public function getBasTar()
    {
      return $this->BasTar;
    }

    /**
     * @param string $BasTar
     * @return \FurkanMeclis\SuratKargo\Data\BirimBazliKargoDetayi
     */
    public function setBasTar($BasTar)
    {
      $this->BasTar = $BasTar;
      return $this;
    }

    /**
     * @return string
     */
    public function getBitTar()
    {
      return $this->BitTar;
    }

    /**
     * @param string $BitTar
     * @return \FurkanMeclis\SuratKargo\Data\BirimBazliKargoDetayi
     */
    public function setBitTar($BitTar)
    {
      $this->BitTar = $BitTar;
      return $this;
    }

    /**
     * @return string
     */
    public function getBirim()
    {
      return $this->Birim;
    }

    /**
     * @param string $Birim
     * @return \FurkanMeclis\SuratKargo\Data\BirimBazliKargoDetayi
     */
    public function setBirim($Birim)
    {
      $this->Birim = $Birim;
      return $this;
    }

}
