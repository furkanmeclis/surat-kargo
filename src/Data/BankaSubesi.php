<?php

namespace FurkanMeclis\SuratKargo\Data;

class BankaSubesi extends SerendipEntity
{

    /**
     * @var string $Aciklama
     */
    protected $Aciklama = null;

    /**
     * @var BankaPointer $Bankasi
     */
    protected $Bankasi = null;

    /**
     * @var Adres $Adresi
     */
    protected $Adresi = null;

    /**
     * @var Iletisim $IletisimBilgileri
     */
    protected $IletisimBilgileri = null;

    /**
     * @var string $Kodu
     */
    protected $Kodu = null;

    /**
     * @var string $Adi
     */
    protected $Adi = null;

    /**
     * @param EntityReadState $ReadState
     * @param int $ObjId
     * @param boolean $Aktif
     * @param int $IsOther
     * @param boolean $usedObjIdForInsert
     * @param OncekiAylaraKayitGirisSiniriValidasyonAsamalari $ValidasyonAsamasi
     * @param boolean $KayitGirisSiniriKontroluUygula
     */
    public function __construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula)
    {
      parent::__construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula);
    }

    /**
     * @return string
     */
    public function getAciklama()
    {
      return $this->Aciklama;
    }

    /**
     * @param string $Aciklama
     * @return \FurkanMeclis\SuratKargo\Data\BankaSubesi
     */
    public function setAciklama($Aciklama)
    {
      $this->Aciklama = $Aciklama;
      return $this;
    }

    /**
     * @return BankaPointer
     */
    public function getBankasi()
    {
      return $this->Bankasi;
    }

    /**
     * @param BankaPointer $Bankasi
     * @return \FurkanMeclis\SuratKargo\Data\BankaSubesi
     */
    public function setBankasi($Bankasi)
    {
      $this->Bankasi = $Bankasi;
      return $this;
    }

    /**
     * @return Adres
     */
    public function getAdresi()
    {
      return $this->Adresi;
    }

    /**
     * @param Adres $Adresi
     * @return \FurkanMeclis\SuratKargo\Data\BankaSubesi
     */
    public function setAdresi($Adresi)
    {
      $this->Adresi = $Adresi;
      return $this;
    }

    /**
     * @return Iletisim
     */
    public function getIletisimBilgileri()
    {
      return $this->IletisimBilgileri;
    }

    /**
     * @param Iletisim $IletisimBilgileri
     * @return \FurkanMeclis\SuratKargo\Data\BankaSubesi
     */
    public function setIletisimBilgileri($IletisimBilgileri)
    {
      $this->IletisimBilgileri = $IletisimBilgileri;
      return $this;
    }

    /**
     * @return string
     */
    public function getKodu()
    {
      return $this->Kodu;
    }

    /**
     * @param string $Kodu
     * @return \FurkanMeclis\SuratKargo\Data\BankaSubesi
     */
    public function setKodu($Kodu)
    {
      $this->Kodu = $Kodu;
      return $this;
    }

    /**
     * @return string
     */
    public function getAdi()
    {
      return $this->Adi;
    }

    /**
     * @param string $Adi
     * @return \FurkanMeclis\SuratKargo\Data\BankaSubesi
     */
    public function setAdi($Adi)
    {
      $this->Adi = $Adi;
      return $this;
    }

}
