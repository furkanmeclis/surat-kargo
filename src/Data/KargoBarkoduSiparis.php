<?php

namespace FurkanMeclis\SuratKargo\Data;

class KargoBarkoduSiparis
{

    /**
     * @var string $cariKodu
     */
    protected $cariKodu = null;

    /**
     * @var string $WebPassword
     */
    protected $WebPassword = null;

    /**
     * @var Gonderi $Gonderientity
     */
    protected $Gonderientity = null;

    /**
     * @param string $cariKodu
     * @param string $WebPassword
     * @param Gonderi $Gonderientity
     */
    public function __construct($cariKodu, $WebPassword, $Gonderientity)
    {
      $this->cariKodu = $cariKodu;
      $this->WebPassword = $WebPassword;
      $this->Gonderientity = $Gonderientity;
    }

    /**
     * @return string
     */
    public function getCariKodu()
    {
      return $this->cariKodu;
    }

    /**
     * @param string $cariKodu
     * @return \FurkanMeclis\SuratKargo\Data\KargoBarkoduSiparis
     */
    public function setCariKodu($cariKodu)
    {
      $this->cariKodu = $cariKodu;
      return $this;
    }

    /**
     * @return string
     */
    public function getWebPassword()
    {
      return $this->WebPassword;
    }

    /**
     * @param string $WebPassword
     * @return \FurkanMeclis\SuratKargo\Data\KargoBarkoduSiparis
     */
    public function setWebPassword($WebPassword)
    {
      $this->WebPassword = $WebPassword;
      return $this;
    }

    /**
     * @return Gonderi
     */
    public function getGonderientity()
    {
      return $this->Gonderientity;
    }

    /**
     * @param Gonderi $Gonderientity
     * @return \FurkanMeclis\SuratKargo\Data\KargoBarkoduSiparis
     */
    public function setGonderientity($Gonderientity)
    {
      $this->Gonderientity = $Gonderientity;
      return $this;
    }

}
