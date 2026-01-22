<?php

namespace FurkanMeclis\SuratKargo\Data;

class TeslimatiYapilanGuneGoreKargoBilgileri
{

    /**
     * @var string $GonderenCariKodu
     */
    protected $GonderenCariKodu = null;

    /**
     * @var string $WebPassword
     */
    protected $WebPassword = null;

    /**
     * @var string $BasTar
     */
    protected $BasTar = null;

    /**
     * @var string $BitTar
     */
    protected $BitTar = null;

    /**
     * @var boolean $TeslimEdilmis
     */
    protected $TeslimEdilmis = null;

    /**
     * @param string $GonderenCariKodu
     * @param string $WebPassword
     * @param string $BasTar
     * @param string $BitTar
     * @param boolean $TeslimEdilmis
     */
    public function __construct($GonderenCariKodu, $WebPassword, $BasTar, $BitTar, $TeslimEdilmis)
    {
      $this->GonderenCariKodu = $GonderenCariKodu;
      $this->WebPassword = $WebPassword;
      $this->BasTar = $BasTar;
      $this->BitTar = $BitTar;
      $this->TeslimEdilmis = $TeslimEdilmis;
    }

    /**
     * @return string
     */
    public function getGonderenCariKodu()
    {
      return $this->GonderenCariKodu;
    }

    /**
     * @param string $GonderenCariKodu
     * @return \FurkanMeclis\SuratKargo\Data\TeslimatiYapilanGuneGoreKargoBilgileri
     */
    public function setGonderenCariKodu($GonderenCariKodu)
    {
      $this->GonderenCariKodu = $GonderenCariKodu;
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
     * @return \FurkanMeclis\SuratKargo\Data\TeslimatiYapilanGuneGoreKargoBilgileri
     */
    public function setWebPassword($WebPassword)
    {
      $this->WebPassword = $WebPassword;
      return $this;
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
     * @return \FurkanMeclis\SuratKargo\Data\TeslimatiYapilanGuneGoreKargoBilgileri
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
     * @return \FurkanMeclis\SuratKargo\Data\TeslimatiYapilanGuneGoreKargoBilgileri
     */
    public function setBitTar($BitTar)
    {
      $this->BitTar = $BitTar;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getTeslimEdilmis()
    {
      return $this->TeslimEdilmis;
    }

    /**
     * @param boolean $TeslimEdilmis
     * @return \FurkanMeclis\SuratKargo\Data\TeslimatiYapilanGuneGoreKargoBilgileri
     */
    public function setTeslimEdilmis($TeslimEdilmis)
    {
      $this->TeslimEdilmis = $TeslimEdilmis;
      return $this;
    }

}
