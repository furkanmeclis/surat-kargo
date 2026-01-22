<?php

namespace FurkanMeclis\SuratKargo\Data;

abstract class AlimSatisElemani extends SerendipEntity
{

    /**
     * @var string $Kodu
     */
    protected $Kodu = null;

    /**
     * @var string $Aciklamasi
     */
    protected $Aciklamasi = null;

    /**
     * @var string $Kullanici
     */
    protected $Kullanici = null;

    /**
     * @var NesneGrubu $Grubu
     */
    protected $Grubu = null;

    /**
     * @var IsYeriPointer $ElemanIsyeri
     */
    protected $ElemanIsyeri = null;

    /**
     * @var string $Email
     */
    protected $Email = null;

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
    public function getKodu()
    {
      return $this->Kodu;
    }

    /**
     * @param string $Kodu
     * @return \FurkanMeclis\SuratKargo\Data\AlimSatisElemani
     */
    public function setKodu($Kodu)
    {
      $this->Kodu = $Kodu;
      return $this;
    }

    /**
     * @return string
     */
    public function getAciklamasi()
    {
      return $this->Aciklamasi;
    }

    /**
     * @param string $Aciklamasi
     * @return \FurkanMeclis\SuratKargo\Data\AlimSatisElemani
     */
    public function setAciklamasi($Aciklamasi)
    {
      $this->Aciklamasi = $Aciklamasi;
      return $this;
    }

    /**
     * @return string
     */
    public function getKullanici()
    {
      return $this->Kullanici;
    }

    /**
     * @param string $Kullanici
     * @return \FurkanMeclis\SuratKargo\Data\AlimSatisElemani
     */
    public function setKullanici($Kullanici)
    {
      $this->Kullanici = $Kullanici;
      return $this;
    }

    /**
     * @return NesneGrubu
     */
    public function getGrubu()
    {
      return $this->Grubu;
    }

    /**
     * @param NesneGrubu $Grubu
     * @return \FurkanMeclis\SuratKargo\Data\AlimSatisElemani
     */
    public function setGrubu($Grubu)
    {
      $this->Grubu = $Grubu;
      return $this;
    }

    /**
     * @return IsYeriPointer
     */
    public function getElemanIsyeri()
    {
      return $this->ElemanIsyeri;
    }

    /**
     * @param IsYeriPointer $ElemanIsyeri
     * @return \FurkanMeclis\SuratKargo\Data\AlimSatisElemani
     */
    public function setElemanIsyeri($ElemanIsyeri)
    {
      $this->ElemanIsyeri = $ElemanIsyeri;
      return $this;
    }

    /**
     * @return string
     */
    public function getEmail()
    {
      return $this->Email;
    }

    /**
     * @param string $Email
     * @return \FurkanMeclis\SuratKargo\Data\AlimSatisElemani
     */
    public function setEmail($Email)
    {
      $this->Email = $Email;
      return $this;
    }

}
