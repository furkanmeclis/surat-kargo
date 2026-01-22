<?php

namespace FurkanMeclis\SuratKargo\Data;

class MuhasebeHesabi extends Hesap
{

    /**
     * @var MuhasebeHesabiPointer $UstHesap
     */
    protected $UstHesap = null;

    /**
     * @var MuhasebeHesapTuruPointer $HesapTuru
     */
    protected $HesapTuru = null;

    /**
     * @var BakiyeTipi $BakiyeTipi
     */
    protected $BakiyeTipi = null;

    /**
     * @var BakiyeTipi $CalismaTipi
     */
    protected $CalismaTipi = null;

    /**
     * @var IslemParaCinsi $IslemParaCinsi
     */
    protected $IslemParaCinsi = null;

    /**
     * @var boolean $Parasal
     */
    protected $Parasal = null;

    /**
     * @var \DateTime $OnayTarihi
     */
    protected $OnayTarihi = null;

    /**
     * @var boolean $ManuelFiseKapali
     */
    protected $ManuelFiseKapali = null;

    /**
     * @var KontrolSekilleri $BakiyeEksiyeDusunce
     */
    protected $BakiyeEksiyeDusunce = null;

    /**
     * @var boolean $KurFarkiHesaplanacak
     */
    protected $KurFarkiHesaplanacak = null;

    /**
     * @var MuhasebeHesabiPointer $KurFarkiGiderHesabi
     */
    protected $KurFarkiGiderHesabi = null;

    /**
     * @var MuhasebeHesabiPointer $KurFarkiGelirHesabi
     */
    protected $KurFarkiGelirHesabi = null;

    /**
     * @var ArrayOfMuhasebeHesabiBakiyesi $Bakiyeler
     */
    protected $Bakiyeler = null;

    /**
     * @var int $Seviye
     */
    protected $Seviye = null;

    /**
     * @var boolean $UcHesapMi
     */
    protected $UcHesapMi = null;

    /**
     * @var boolean $HareketleriOlsadaKaydet
     */
    protected $HareketleriOlsadaKaydet = null;

    /**
     * @var string $OrtakHesapPlaniKodu
     */
    protected $OrtakHesapPlaniKodu = null;

    /**
     * @param EntityReadState $ReadState
     * @param int $ObjId
     * @param boolean $Aktif
     * @param int $IsOther
     * @param boolean $usedObjIdForInsert
     * @param OncekiAylaraKayitGirisSiniriValidasyonAsamalari $ValidasyonAsamasi
     * @param boolean $KayitGirisSiniriKontroluUygula
     * @param BakiyeTipi $BakiyeTipi
     * @param BakiyeTipi $CalismaTipi
     * @param IslemParaCinsi $IslemParaCinsi
     * @param boolean $Parasal
     * @param \DateTime $OnayTarihi
     * @param boolean $ManuelFiseKapali
     * @param KontrolSekilleri $BakiyeEksiyeDusunce
     * @param boolean $KurFarkiHesaplanacak
     * @param int $Seviye
     * @param boolean $UcHesapMi
     * @param boolean $HareketleriOlsadaKaydet
     */
    public function __construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula, $BakiyeTipi, $CalismaTipi, $IslemParaCinsi, $Parasal, \DateTime $OnayTarihi, $ManuelFiseKapali, $BakiyeEksiyeDusunce, $KurFarkiHesaplanacak, $Seviye, $UcHesapMi, $HareketleriOlsadaKaydet)
    {
      parent::__construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula);
      $this->BakiyeTipi = $BakiyeTipi;
      $this->CalismaTipi = $CalismaTipi;
      $this->IslemParaCinsi = $IslemParaCinsi;
      $this->Parasal = $Parasal;
      $this->OnayTarihi = $OnayTarihi->format(\DateTime::ATOM);
      $this->ManuelFiseKapali = $ManuelFiseKapali;
      $this->BakiyeEksiyeDusunce = $BakiyeEksiyeDusunce;
      $this->KurFarkiHesaplanacak = $KurFarkiHesaplanacak;
      $this->Seviye = $Seviye;
      $this->UcHesapMi = $UcHesapMi;
      $this->HareketleriOlsadaKaydet = $HareketleriOlsadaKaydet;
    }

    /**
     * @return MuhasebeHesabiPointer
     */
    public function getUstHesap()
    {
      return $this->UstHesap;
    }

    /**
     * @param MuhasebeHesabiPointer $UstHesap
     * @return \FurkanMeclis\SuratKargo\Data\MuhasebeHesabi
     */
    public function setUstHesap($UstHesap)
    {
      $this->UstHesap = $UstHesap;
      return $this;
    }

    /**
     * @return MuhasebeHesapTuruPointer
     */
    public function getHesapTuru()
    {
      return $this->HesapTuru;
    }

    /**
     * @param MuhasebeHesapTuruPointer $HesapTuru
     * @return \FurkanMeclis\SuratKargo\Data\MuhasebeHesabi
     */
    public function setHesapTuru($HesapTuru)
    {
      $this->HesapTuru = $HesapTuru;
      return $this;
    }

    /**
     * @return BakiyeTipi
     */
    public function getBakiyeTipi()
    {
      return $this->BakiyeTipi;
    }

    /**
     * @param BakiyeTipi $BakiyeTipi
     * @return \FurkanMeclis\SuratKargo\Data\MuhasebeHesabi
     */
    public function setBakiyeTipi($BakiyeTipi)
    {
      $this->BakiyeTipi = $BakiyeTipi;
      return $this;
    }

    /**
     * @return BakiyeTipi
     */
    public function getCalismaTipi()
    {
      return $this->CalismaTipi;
    }

    /**
     * @param BakiyeTipi $CalismaTipi
     * @return \FurkanMeclis\SuratKargo\Data\MuhasebeHesabi
     */
    public function setCalismaTipi($CalismaTipi)
    {
      $this->CalismaTipi = $CalismaTipi;
      return $this;
    }

    /**
     * @return IslemParaCinsi
     */
    public function getIslemParaCinsi()
    {
      return $this->IslemParaCinsi;
    }

    /**
     * @param IslemParaCinsi $IslemParaCinsi
     * @return \FurkanMeclis\SuratKargo\Data\MuhasebeHesabi
     */
    public function setIslemParaCinsi($IslemParaCinsi)
    {
      $this->IslemParaCinsi = $IslemParaCinsi;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getParasal()
    {
      return $this->Parasal;
    }

    /**
     * @param boolean $Parasal
     * @return \FurkanMeclis\SuratKargo\Data\MuhasebeHesabi
     */
    public function setParasal($Parasal)
    {
      $this->Parasal = $Parasal;
      return $this;
    }

    /**
     * @return \DateTime
     */
    public function getOnayTarihi()
    {
      if ($this->OnayTarihi == null) {
        return null;
      } else {
        try {
          return new \DateTime($this->OnayTarihi);
        } catch (\Exception $e) {
          return false;
        }
      }
    }

    /**
     * @param \DateTime $OnayTarihi
     * @return \FurkanMeclis\SuratKargo\Data\MuhasebeHesabi
     */
    public function setOnayTarihi(\DateTime $OnayTarihi)
    {
      $this->OnayTarihi = $OnayTarihi->format(\DateTime::ATOM);
      return $this;
    }

    /**
     * @return boolean
     */
    public function getManuelFiseKapali()
    {
      return $this->ManuelFiseKapali;
    }

    /**
     * @param boolean $ManuelFiseKapali
     * @return \FurkanMeclis\SuratKargo\Data\MuhasebeHesabi
     */
    public function setManuelFiseKapali($ManuelFiseKapali)
    {
      $this->ManuelFiseKapali = $ManuelFiseKapali;
      return $this;
    }

    /**
     * @return KontrolSekilleri
     */
    public function getBakiyeEksiyeDusunce()
    {
      return $this->BakiyeEksiyeDusunce;
    }

    /**
     * @param KontrolSekilleri $BakiyeEksiyeDusunce
     * @return \FurkanMeclis\SuratKargo\Data\MuhasebeHesabi
     */
    public function setBakiyeEksiyeDusunce($BakiyeEksiyeDusunce)
    {
      $this->BakiyeEksiyeDusunce = $BakiyeEksiyeDusunce;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getKurFarkiHesaplanacak()
    {
      return $this->KurFarkiHesaplanacak;
    }

    /**
     * @param boolean $KurFarkiHesaplanacak
     * @return \FurkanMeclis\SuratKargo\Data\MuhasebeHesabi
     */
    public function setKurFarkiHesaplanacak($KurFarkiHesaplanacak)
    {
      $this->KurFarkiHesaplanacak = $KurFarkiHesaplanacak;
      return $this;
    }

    /**
     * @return MuhasebeHesabiPointer
     */
    public function getKurFarkiGiderHesabi()
    {
      return $this->KurFarkiGiderHesabi;
    }

    /**
     * @param MuhasebeHesabiPointer $KurFarkiGiderHesabi
     * @return \FurkanMeclis\SuratKargo\Data\MuhasebeHesabi
     */
    public function setKurFarkiGiderHesabi($KurFarkiGiderHesabi)
    {
      $this->KurFarkiGiderHesabi = $KurFarkiGiderHesabi;
      return $this;
    }

    /**
     * @return MuhasebeHesabiPointer
     */
    public function getKurFarkiGelirHesabi()
    {
      return $this->KurFarkiGelirHesabi;
    }

    /**
     * @param MuhasebeHesabiPointer $KurFarkiGelirHesabi
     * @return \FurkanMeclis\SuratKargo\Data\MuhasebeHesabi
     */
    public function setKurFarkiGelirHesabi($KurFarkiGelirHesabi)
    {
      $this->KurFarkiGelirHesabi = $KurFarkiGelirHesabi;
      return $this;
    }

    /**
     * @return ArrayOfMuhasebeHesabiBakiyesi
     */
    public function getBakiyeler()
    {
      return $this->Bakiyeler;
    }

    /**
     * @param ArrayOfMuhasebeHesabiBakiyesi $Bakiyeler
     * @return \FurkanMeclis\SuratKargo\Data\MuhasebeHesabi
     */
    public function setBakiyeler($Bakiyeler)
    {
      $this->Bakiyeler = $Bakiyeler;
      return $this;
    }

    /**
     * @return int
     */
    public function getSeviye()
    {
      return $this->Seviye;
    }

    /**
     * @param int $Seviye
     * @return \FurkanMeclis\SuratKargo\Data\MuhasebeHesabi
     */
    public function setSeviye($Seviye)
    {
      $this->Seviye = $Seviye;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getUcHesapMi()
    {
      return $this->UcHesapMi;
    }

    /**
     * @param boolean $UcHesapMi
     * @return \FurkanMeclis\SuratKargo\Data\MuhasebeHesabi
     */
    public function setUcHesapMi($UcHesapMi)
    {
      $this->UcHesapMi = $UcHesapMi;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getHareketleriOlsadaKaydet()
    {
      return $this->HareketleriOlsadaKaydet;
    }

    /**
     * @param boolean $HareketleriOlsadaKaydet
     * @return \FurkanMeclis\SuratKargo\Data\MuhasebeHesabi
     */
    public function setHareketleriOlsadaKaydet($HareketleriOlsadaKaydet)
    {
      $this->HareketleriOlsadaKaydet = $HareketleriOlsadaKaydet;
      return $this;
    }

    /**
     * @return string
     */
    public function getOrtakHesapPlaniKodu()
    {
      return $this->OrtakHesapPlaniKodu;
    }

    /**
     * @param string $OrtakHesapPlaniKodu
     * @return \FurkanMeclis\SuratKargo\Data\MuhasebeHesabi
     */
    public function setOrtakHesapPlaniKodu($OrtakHesapPlaniKodu)
    {
      $this->OrtakHesapPlaniKodu = $OrtakHesapPlaniKodu;
      return $this;
    }

}
