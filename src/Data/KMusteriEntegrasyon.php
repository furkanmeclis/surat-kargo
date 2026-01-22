<?php

namespace FurkanMeclis\SuratKargo\Data;

class KMusteriEntegrasyon extends Entity
{

    /**
     * @var int $MusteriCariIl_ObjId
     */
    protected $MusteriCariIl_ObjId = null;

    /**
     * @var int $MusteriCariBolgesi_ObjId
     */
    protected $MusteriCariBolgesi_ObjId = null;

    /**
     * @var float $MusteriKapidaTahsilatTutari
     */
    protected $MusteriKapidaTahsilatTutari = null;

    /**
     * @var string $WhopPays
     */
    protected $WhopPays = null;

    /**
     * @var string $MusteriCariId
     */
    protected $MusteriCariId = null;

    /**
     * @var string $MusteriCariAdresiId
     */
    protected $MusteriCariAdresiId = null;

    /**
     * @var KCariPointer $SerendipCari
     */
    protected $SerendipCari = null;

    /**
     * @var KAdresPointer $SerendipCariAdresi
     */
    protected $SerendipCariAdresi = null;

    /**
     * @var string $MusteriCariAdi
     */
    protected $MusteriCariAdi = null;

    /**
     * @var string $MusteriCariSoyadi
     */
    protected $MusteriCariSoyadi = null;

    /**
     * @var string $MusteriCariAdresi
     */
    protected $MusteriCariAdresi = null;

    /**
     * @var string $MusteriCariIl
     */
    protected $MusteriCariIl = null;

    /**
     * @var string $MusteriCariBolgesi
     */
    protected $MusteriCariBolgesi = null;

    /**
     * @var string $MusteriCariPostaKodu
     */
    protected $MusteriCariPostaKodu = null;

    /**
     * @var string $MusteriCariTelefonNo
     */
    protected $MusteriCariTelefonNo = null;

    /**
     * @var MusteriEntegrasyon $MusteriEntegrasyon
     */
    protected $MusteriEntegrasyon = null;

    /**
     * @var string $MusteriCariKodu
     */
    protected $MusteriCariKodu = null;

    /**
     * @var string $UniqueCodeText
     */
    protected $UniqueCodeText = null;

    /**
     * @var string $TeslimSubeKodu
     */
    protected $TeslimSubeKodu = null;

    /**
     * @var string $TCKN
     */
    protected $TCKN = null;

    /**
     * @param EntityReadState $ReadState
     * @param int $ObjId
     * @param boolean $Aktif
     * @param int $IsOther
     * @param boolean $usedObjIdForInsert
     * @param OncekiAylaraKayitGirisSiniriValidasyonAsamalari $ValidasyonAsamasi
     * @param boolean $KayitGirisSiniriKontroluUygula
     * @param int $MusteriCariIl_ObjId
     * @param int $MusteriCariBolgesi_ObjId
     * @param float $MusteriKapidaTahsilatTutari
     * @param MusteriEntegrasyon $MusteriEntegrasyon
     */
    public function __construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula, $MusteriCariIl_ObjId, $MusteriCariBolgesi_ObjId, $MusteriKapidaTahsilatTutari, $MusteriEntegrasyon)
    {
      parent::__construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula);
      $this->MusteriCariIl_ObjId = $MusteriCariIl_ObjId;
      $this->MusteriCariBolgesi_ObjId = $MusteriCariBolgesi_ObjId;
      $this->MusteriKapidaTahsilatTutari = $MusteriKapidaTahsilatTutari;
      $this->MusteriEntegrasyon = $MusteriEntegrasyon;
    }

    /**
     * @return int
     */
    public function getMusteriCariIl_ObjId()
    {
      return $this->MusteriCariIl_ObjId;
    }

    /**
     * @param int $MusteriCariIl_ObjId
     * @return \FurkanMeclis\SuratKargo\Data\KMusteriEntegrasyon
     */
    public function setMusteriCariIl_ObjId($MusteriCariIl_ObjId)
    {
      $this->MusteriCariIl_ObjId = $MusteriCariIl_ObjId;
      return $this;
    }

    /**
     * @return int
     */
    public function getMusteriCariBolgesi_ObjId()
    {
      return $this->MusteriCariBolgesi_ObjId;
    }

    /**
     * @param int $MusteriCariBolgesi_ObjId
     * @return \FurkanMeclis\SuratKargo\Data\KMusteriEntegrasyon
     */
    public function setMusteriCariBolgesi_ObjId($MusteriCariBolgesi_ObjId)
    {
      $this->MusteriCariBolgesi_ObjId = $MusteriCariBolgesi_ObjId;
      return $this;
    }

    /**
     * @return float
     */
    public function getMusteriKapidaTahsilatTutari()
    {
      return $this->MusteriKapidaTahsilatTutari;
    }

    /**
     * @param float $MusteriKapidaTahsilatTutari
     * @return \FurkanMeclis\SuratKargo\Data\KMusteriEntegrasyon
     */
    public function setMusteriKapidaTahsilatTutari($MusteriKapidaTahsilatTutari)
    {
      $this->MusteriKapidaTahsilatTutari = $MusteriKapidaTahsilatTutari;
      return $this;
    }

    /**
     * @return string
     */
    public function getWhopPays()
    {
      return $this->WhopPays;
    }

    /**
     * @param string $WhopPays
     * @return \FurkanMeclis\SuratKargo\Data\KMusteriEntegrasyon
     */
    public function setWhopPays($WhopPays)
    {
      $this->WhopPays = $WhopPays;
      return $this;
    }

    /**
     * @return string
     */
    public function getMusteriCariId()
    {
      return $this->MusteriCariId;
    }

    /**
     * @param string $MusteriCariId
     * @return \FurkanMeclis\SuratKargo\Data\KMusteriEntegrasyon
     */
    public function setMusteriCariId($MusteriCariId)
    {
      $this->MusteriCariId = $MusteriCariId;
      return $this;
    }

    /**
     * @return string
     */
    public function getMusteriCariAdresiId()
    {
      return $this->MusteriCariAdresiId;
    }

    /**
     * @param string $MusteriCariAdresiId
     * @return \FurkanMeclis\SuratKargo\Data\KMusteriEntegrasyon
     */
    public function setMusteriCariAdresiId($MusteriCariAdresiId)
    {
      $this->MusteriCariAdresiId = $MusteriCariAdresiId;
      return $this;
    }

    /**
     * @return KCariPointer
     */
    public function getSerendipCari()
    {
      return $this->SerendipCari;
    }

    /**
     * @param KCariPointer $SerendipCari
     * @return \FurkanMeclis\SuratKargo\Data\KMusteriEntegrasyon
     */
    public function setSerendipCari($SerendipCari)
    {
      $this->SerendipCari = $SerendipCari;
      return $this;
    }

    /**
     * @return KAdresPointer
     */
    public function getSerendipCariAdresi()
    {
      return $this->SerendipCariAdresi;
    }

    /**
     * @param KAdresPointer $SerendipCariAdresi
     * @return \FurkanMeclis\SuratKargo\Data\KMusteriEntegrasyon
     */
    public function setSerendipCariAdresi($SerendipCariAdresi)
    {
      $this->SerendipCariAdresi = $SerendipCariAdresi;
      return $this;
    }

    /**
     * @return string
     */
    public function getMusteriCariAdi()
    {
      return $this->MusteriCariAdi;
    }

    /**
     * @param string $MusteriCariAdi
     * @return \FurkanMeclis\SuratKargo\Data\KMusteriEntegrasyon
     */
    public function setMusteriCariAdi($MusteriCariAdi)
    {
      $this->MusteriCariAdi = $MusteriCariAdi;
      return $this;
    }

    /**
     * @return string
     */
    public function getMusteriCariSoyadi()
    {
      return $this->MusteriCariSoyadi;
    }

    /**
     * @param string $MusteriCariSoyadi
     * @return \FurkanMeclis\SuratKargo\Data\KMusteriEntegrasyon
     */
    public function setMusteriCariSoyadi($MusteriCariSoyadi)
    {
      $this->MusteriCariSoyadi = $MusteriCariSoyadi;
      return $this;
    }

    /**
     * @return string
     */
    public function getMusteriCariAdresi()
    {
      return $this->MusteriCariAdresi;
    }

    /**
     * @param string $MusteriCariAdresi
     * @return \FurkanMeclis\SuratKargo\Data\KMusteriEntegrasyon
     */
    public function setMusteriCariAdresi($MusteriCariAdresi)
    {
      $this->MusteriCariAdresi = $MusteriCariAdresi;
      return $this;
    }

    /**
     * @return string
     */
    public function getMusteriCariIl()
    {
      return $this->MusteriCariIl;
    }

    /**
     * @param string $MusteriCariIl
     * @return \FurkanMeclis\SuratKargo\Data\KMusteriEntegrasyon
     */
    public function setMusteriCariIl($MusteriCariIl)
    {
      $this->MusteriCariIl = $MusteriCariIl;
      return $this;
    }

    /**
     * @return string
     */
    public function getMusteriCariBolgesi()
    {
      return $this->MusteriCariBolgesi;
    }

    /**
     * @param string $MusteriCariBolgesi
     * @return \FurkanMeclis\SuratKargo\Data\KMusteriEntegrasyon
     */
    public function setMusteriCariBolgesi($MusteriCariBolgesi)
    {
      $this->MusteriCariBolgesi = $MusteriCariBolgesi;
      return $this;
    }

    /**
     * @return string
     */
    public function getMusteriCariPostaKodu()
    {
      return $this->MusteriCariPostaKodu;
    }

    /**
     * @param string $MusteriCariPostaKodu
     * @return \FurkanMeclis\SuratKargo\Data\KMusteriEntegrasyon
     */
    public function setMusteriCariPostaKodu($MusteriCariPostaKodu)
    {
      $this->MusteriCariPostaKodu = $MusteriCariPostaKodu;
      return $this;
    }

    /**
     * @return string
     */
    public function getMusteriCariTelefonNo()
    {
      return $this->MusteriCariTelefonNo;
    }

    /**
     * @param string $MusteriCariTelefonNo
     * @return \FurkanMeclis\SuratKargo\Data\KMusteriEntegrasyon
     */
    public function setMusteriCariTelefonNo($MusteriCariTelefonNo)
    {
      $this->MusteriCariTelefonNo = $MusteriCariTelefonNo;
      return $this;
    }

    /**
     * @return MusteriEntegrasyon
     */
    public function getMusteriEntegrasyon()
    {
      return $this->MusteriEntegrasyon;
    }

    /**
     * @param MusteriEntegrasyon $MusteriEntegrasyon
     * @return \FurkanMeclis\SuratKargo\Data\KMusteriEntegrasyon
     */
    public function setMusteriEntegrasyon($MusteriEntegrasyon)
    {
      $this->MusteriEntegrasyon = $MusteriEntegrasyon;
      return $this;
    }

    /**
     * @return string
     */
    public function getMusteriCariKodu()
    {
      return $this->MusteriCariKodu;
    }

    /**
     * @param string $MusteriCariKodu
     * @return \FurkanMeclis\SuratKargo\Data\KMusteriEntegrasyon
     */
    public function setMusteriCariKodu($MusteriCariKodu)
    {
      $this->MusteriCariKodu = $MusteriCariKodu;
      return $this;
    }

    /**
     * @return string
     */
    public function getUniqueCodeText()
    {
      return $this->UniqueCodeText;
    }

    /**
     * @param string $UniqueCodeText
     * @return \FurkanMeclis\SuratKargo\Data\KMusteriEntegrasyon
     */
    public function setUniqueCodeText($UniqueCodeText)
    {
      $this->UniqueCodeText = $UniqueCodeText;
      return $this;
    }

    /**
     * @return string
     */
    public function getTeslimSubeKodu()
    {
      return $this->TeslimSubeKodu;
    }

    /**
     * @param string $TeslimSubeKodu
     * @return \FurkanMeclis\SuratKargo\Data\KMusteriEntegrasyon
     */
    public function setTeslimSubeKodu($TeslimSubeKodu)
    {
      $this->TeslimSubeKodu = $TeslimSubeKodu;
      return $this;
    }

    /**
     * @return string
     */
    public function getTCKN()
    {
      return $this->TCKN;
    }

    /**
     * @param string $TCKN
     * @return \FurkanMeclis\SuratKargo\Data\KMusteriEntegrasyon
     */
    public function setTCKN($TCKN)
    {
      $this->TCKN = $TCKN;
      return $this;
    }

}
