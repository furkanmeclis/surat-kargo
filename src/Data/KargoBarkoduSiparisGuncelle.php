<?php

namespace FurkanMeclis\SuratKargo\Data;

class KargoBarkoduSiparisGuncelle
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
     * @var KWebGonderiGirisi $Gonderientity
     */
    protected $Gonderientity = null;

    /**
     * @var KWebCari $webcari
     */
    protected $webcari = null;

    /**
     * @var ArrayOfKWebGonderiGirisiKargo $k
     */
    protected $k = null;

    /**
     * @param string $cariKodu
     * @param string $WebPassword
     * @param KWebGonderiGirisi $Gonderientity
     * @param KWebCari $webcari
     * @param ArrayOfKWebGonderiGirisiKargo $k
     */
    public function __construct($cariKodu, $WebPassword, $Gonderientity, $webcari, $k)
    {
      $this->cariKodu = $cariKodu;
      $this->WebPassword = $WebPassword;
      $this->Gonderientity = $Gonderientity;
      $this->webcari = $webcari;
      $this->k = $k;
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
     * @return \FurkanMeclis\SuratKargo\Data\KargoBarkoduSiparisGuncelle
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
     * @return \FurkanMeclis\SuratKargo\Data\KargoBarkoduSiparisGuncelle
     */
    public function setWebPassword($WebPassword)
    {
      $this->WebPassword = $WebPassword;
      return $this;
    }

    /**
     * @return KWebGonderiGirisi
     */
    public function getGonderientity()
    {
      return $this->Gonderientity;
    }

    /**
     * @param KWebGonderiGirisi $Gonderientity
     * @return \FurkanMeclis\SuratKargo\Data\KargoBarkoduSiparisGuncelle
     */
    public function setGonderientity($Gonderientity)
    {
      $this->Gonderientity = $Gonderientity;
      return $this;
    }

    /**
     * @return KWebCari
     */
    public function getWebcari()
    {
      return $this->webcari;
    }

    /**
     * @param KWebCari $webcari
     * @return \FurkanMeclis\SuratKargo\Data\KargoBarkoduSiparisGuncelle
     */
    public function setWebcari($webcari)
    {
      $this->webcari = $webcari;
      return $this;
    }

    /**
     * @return ArrayOfKWebGonderiGirisiKargo
     */
    public function getK()
    {
      return $this->k;
    }

    /**
     * @param ArrayOfKWebGonderiGirisiKargo $k
     * @return \FurkanMeclis\SuratKargo\Data\KargoBarkoduSiparisGuncelle
     */
    public function setK($k)
    {
      $this->k = $k;
      return $this;
    }

}
