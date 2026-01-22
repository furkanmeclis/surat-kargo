<?php

namespace FurkanMeclis\SuratKargo\Data;

class KWebGonderiGirisiKargo extends Entity
{

    /**
     * @var KWebGonderiGirisi $Gonderi
     */
    protected $Gonderi = null;

    /**
     * @var KKargo $Kargo
     */
    protected $Kargo = null;

    /**
     * @var string $ParcaSiraSayi
     */
    protected $ParcaSiraSayi = null;

    /**
     * @var string $Barkod
     */
    protected $Barkod = null;

    /**
     * @var string $BarkodData
     */
    protected $BarkodData = null;

    /**
     * @var string $TakipNo
     */
    protected $TakipNo = null;

    /**
     * @var boolean $Okutuldumu
     */
    protected $Okutuldumu = null;

    /**
     * @param EntityReadState $ReadState
     * @param int $ObjId
     * @param boolean $Aktif
     * @param int $IsOther
     * @param boolean $usedObjIdForInsert
     * @param OncekiAylaraKayitGirisSiniriValidasyonAsamalari $ValidasyonAsamasi
     * @param boolean $KayitGirisSiniriKontroluUygula
     * @param boolean $Okutuldumu
     */
    public function __construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula, $Okutuldumu)
    {
      parent::__construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula);
      $this->Okutuldumu = $Okutuldumu;
    }

    /**
     * @return KWebGonderiGirisi
     */
    public function getGonderi()
    {
      return $this->Gonderi;
    }

    /**
     * @param KWebGonderiGirisi $Gonderi
     * @return \FurkanMeclis\SuratKargo\Data\KWebGonderiGirisiKargo
     */
    public function setGonderi($Gonderi)
    {
      $this->Gonderi = $Gonderi;
      return $this;
    }

    /**
     * @return KKargo
     */
    public function getKargo()
    {
      return $this->Kargo;
    }

    /**
     * @param KKargo $Kargo
     * @return \FurkanMeclis\SuratKargo\Data\KWebGonderiGirisiKargo
     */
    public function setKargo($Kargo)
    {
      $this->Kargo = $Kargo;
      return $this;
    }

    /**
     * @return string
     */
    public function getParcaSiraSayi()
    {
      return $this->ParcaSiraSayi;
    }

    /**
     * @param string $ParcaSiraSayi
     * @return \FurkanMeclis\SuratKargo\Data\KWebGonderiGirisiKargo
     */
    public function setParcaSiraSayi($ParcaSiraSayi)
    {
      $this->ParcaSiraSayi = $ParcaSiraSayi;
      return $this;
    }

    /**
     * @return string
     */
    public function getBarkod()
    {
      return $this->Barkod;
    }

    /**
     * @param string $Barkod
     * @return \FurkanMeclis\SuratKargo\Data\KWebGonderiGirisiKargo
     */
    public function setBarkod($Barkod)
    {
      $this->Barkod = $Barkod;
      return $this;
    }

    /**
     * @return string
     */
    public function getBarkodData()
    {
      return $this->BarkodData;
    }

    /**
     * @param string $BarkodData
     * @return \FurkanMeclis\SuratKargo\Data\KWebGonderiGirisiKargo
     */
    public function setBarkodData($BarkodData)
    {
      $this->BarkodData = $BarkodData;
      return $this;
    }

    /**
     * @return string
     */
    public function getTakipNo()
    {
      return $this->TakipNo;
    }

    /**
     * @param string $TakipNo
     * @return \FurkanMeclis\SuratKargo\Data\KWebGonderiGirisiKargo
     */
    public function setTakipNo($TakipNo)
    {
      $this->TakipNo = $TakipNo;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getOkutuldumu()
    {
      return $this->Okutuldumu;
    }

    /**
     * @param boolean $Okutuldumu
     * @return \FurkanMeclis\SuratKargo\Data\KWebGonderiGirisiKargo
     */
    public function setOkutuldumu($Okutuldumu)
    {
      $this->Okutuldumu = $Okutuldumu;
      return $this;
    }

}
