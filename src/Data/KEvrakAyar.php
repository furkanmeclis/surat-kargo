<?php

namespace FurkanMeclis\SuratKargo\Data;

class KEvrakAyar extends Entity
{

    /**
     * @var string $Adi
     */
    protected $Adi = null;

    /**
     * @var string $Aciklama
     */
    protected $Aciklama = null;

    /**
     * @var FATTES $EvrakTipi
     */
    protected $EvrakTipi = null;

    /**
     * @var KHizmetPointer $Hizmeti
     */
    protected $Hizmeti = null;

    /**
     * @var boolean $IsEkhizmetVar
     */
    protected $IsEkhizmetVar = null;

    /**
     * @var KEvrakFiyatHasaplamaSekli $FiyatHesaplamaSekli
     */
    protected $FiyatHesaplamaSekli = null;

    /**
     * @var boolean $IsKargoTasiniyor
     */
    protected $IsKargoTasiniyor = null;

    /**
     * @var KEvrakCariTipi $CariTipi
     */
    protected $CariTipi = null;

    /**
     * @var KEvrakSubeTipi $SubeTipi
     */
    protected $SubeTipi = null;

    /**
     * @var boolean $IsAraciFirmaVar
     */
    protected $IsAraciFirmaVar = null;

    /**
     * @var KEvrakTurleri $EvrakTuru
     */
    protected $EvrakTuru = null;

    /**
     * @var KOdemSekliTipi $OdemeSekliTipi
     */
    protected $OdemeSekliTipi = null;

    /**
     * @var boolean $IsKDVManual
     */
    protected $IsKDVManual = null;

    /**
     * @var boolean $IsFaturalasacak
     */
    protected $IsFaturalasacak = null;

    /**
     * @var KargoDurum $KargoIlkDurum
     */
    protected $KargoIlkDurum = null;

    /**
     * @var int $AyarRengi
     */
    protected $AyarRengi = null;

    /**
     * @var boolean $IsSatisEvraki
     */
    protected $IsSatisEvraki = null;

    /**
     * @var boolean $IsTahsilatSubesiSerbest
     */
    protected $IsTahsilatSubesiSerbest = null;

    /**
     * @var boolean $IsSonradanDegistirilebilir
     */
    protected $IsSonradanDegistirilebilir = null;

    /**
     * @var boolean $IsHizmetSatirdanSecilecek
     */
    protected $IsHizmetSatirdanSecilecek = null;

    /**
     * @param EntityReadState $ReadState
     * @param int $ObjId
     * @param boolean $Aktif
     * @param int $IsOther
     * @param boolean $usedObjIdForInsert
     * @param OncekiAylaraKayitGirisSiniriValidasyonAsamalari $ValidasyonAsamasi
     * @param boolean $KayitGirisSiniriKontroluUygula
     * @param FATTES $EvrakTipi
     * @param boolean $IsEkhizmetVar
     * @param KEvrakFiyatHasaplamaSekli $FiyatHesaplamaSekli
     * @param boolean $IsKargoTasiniyor
     * @param KEvrakCariTipi $CariTipi
     * @param KEvrakSubeTipi $SubeTipi
     * @param boolean $IsAraciFirmaVar
     * @param KEvrakTurleri $EvrakTuru
     * @param KOdemSekliTipi $OdemeSekliTipi
     * @param boolean $IsKDVManual
     * @param boolean $IsFaturalasacak
     * @param KargoDurum $KargoIlkDurum
     * @param int $AyarRengi
     * @param boolean $IsSatisEvraki
     * @param boolean $IsTahsilatSubesiSerbest
     * @param boolean $IsSonradanDegistirilebilir
     * @param boolean $IsHizmetSatirdanSecilecek
     */
    public function __construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula, $EvrakTipi, $IsEkhizmetVar, $FiyatHesaplamaSekli, $IsKargoTasiniyor, $CariTipi, $SubeTipi, $IsAraciFirmaVar, $EvrakTuru, $OdemeSekliTipi, $IsKDVManual, $IsFaturalasacak, $KargoIlkDurum, $AyarRengi, $IsSatisEvraki, $IsTahsilatSubesiSerbest, $IsSonradanDegistirilebilir, $IsHizmetSatirdanSecilecek)
    {
      parent::__construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula);
      $this->EvrakTipi = $EvrakTipi;
      $this->IsEkhizmetVar = $IsEkhizmetVar;
      $this->FiyatHesaplamaSekli = $FiyatHesaplamaSekli;
      $this->IsKargoTasiniyor = $IsKargoTasiniyor;
      $this->CariTipi = $CariTipi;
      $this->SubeTipi = $SubeTipi;
      $this->IsAraciFirmaVar = $IsAraciFirmaVar;
      $this->EvrakTuru = $EvrakTuru;
      $this->OdemeSekliTipi = $OdemeSekliTipi;
      $this->IsKDVManual = $IsKDVManual;
      $this->IsFaturalasacak = $IsFaturalasacak;
      $this->KargoIlkDurum = $KargoIlkDurum;
      $this->AyarRengi = $AyarRengi;
      $this->IsSatisEvraki = $IsSatisEvraki;
      $this->IsTahsilatSubesiSerbest = $IsTahsilatSubesiSerbest;
      $this->IsSonradanDegistirilebilir = $IsSonradanDegistirilebilir;
      $this->IsHizmetSatirdanSecilecek = $IsHizmetSatirdanSecilecek;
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
     * @return \FurkanMeclis\SuratKargo\Data\KEvrakAyar
     */
    public function setAdi($Adi)
    {
      $this->Adi = $Adi;
      return $this;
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
     * @return \FurkanMeclis\SuratKargo\Data\KEvrakAyar
     */
    public function setAciklama($Aciklama)
    {
      $this->Aciklama = $Aciklama;
      return $this;
    }

    /**
     * @return FATTES
     */
    public function getEvrakTipi()
    {
      return $this->EvrakTipi;
    }

    /**
     * @param FATTES $EvrakTipi
     * @return \FurkanMeclis\SuratKargo\Data\KEvrakAyar
     */
    public function setEvrakTipi($EvrakTipi)
    {
      $this->EvrakTipi = $EvrakTipi;
      return $this;
    }

    /**
     * @return KHizmetPointer
     */
    public function getHizmeti()
    {
      return $this->Hizmeti;
    }

    /**
     * @param KHizmetPointer $Hizmeti
     * @return \FurkanMeclis\SuratKargo\Data\KEvrakAyar
     */
    public function setHizmeti($Hizmeti)
    {
      $this->Hizmeti = $Hizmeti;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getIsEkhizmetVar()
    {
      return $this->IsEkhizmetVar;
    }

    /**
     * @param boolean $IsEkhizmetVar
     * @return \FurkanMeclis\SuratKargo\Data\KEvrakAyar
     */
    public function setIsEkhizmetVar($IsEkhizmetVar)
    {
      $this->IsEkhizmetVar = $IsEkhizmetVar;
      return $this;
    }

    /**
     * @return KEvrakFiyatHasaplamaSekli
     */
    public function getFiyatHesaplamaSekli()
    {
      return $this->FiyatHesaplamaSekli;
    }

    /**
     * @param KEvrakFiyatHasaplamaSekli $FiyatHesaplamaSekli
     * @return \FurkanMeclis\SuratKargo\Data\KEvrakAyar
     */
    public function setFiyatHesaplamaSekli($FiyatHesaplamaSekli)
    {
      $this->FiyatHesaplamaSekli = $FiyatHesaplamaSekli;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getIsKargoTasiniyor()
    {
      return $this->IsKargoTasiniyor;
    }

    /**
     * @param boolean $IsKargoTasiniyor
     * @return \FurkanMeclis\SuratKargo\Data\KEvrakAyar
     */
    public function setIsKargoTasiniyor($IsKargoTasiniyor)
    {
      $this->IsKargoTasiniyor = $IsKargoTasiniyor;
      return $this;
    }

    /**
     * @return KEvrakCariTipi
     */
    public function getCariTipi()
    {
      return $this->CariTipi;
    }

    /**
     * @param KEvrakCariTipi $CariTipi
     * @return \FurkanMeclis\SuratKargo\Data\KEvrakAyar
     */
    public function setCariTipi($CariTipi)
    {
      $this->CariTipi = $CariTipi;
      return $this;
    }

    /**
     * @return KEvrakSubeTipi
     */
    public function getSubeTipi()
    {
      return $this->SubeTipi;
    }

    /**
     * @param KEvrakSubeTipi $SubeTipi
     * @return \FurkanMeclis\SuratKargo\Data\KEvrakAyar
     */
    public function setSubeTipi($SubeTipi)
    {
      $this->SubeTipi = $SubeTipi;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getIsAraciFirmaVar()
    {
      return $this->IsAraciFirmaVar;
    }

    /**
     * @param boolean $IsAraciFirmaVar
     * @return \FurkanMeclis\SuratKargo\Data\KEvrakAyar
     */
    public function setIsAraciFirmaVar($IsAraciFirmaVar)
    {
      $this->IsAraciFirmaVar = $IsAraciFirmaVar;
      return $this;
    }

    /**
     * @return KEvrakTurleri
     */
    public function getEvrakTuru()
    {
      return $this->EvrakTuru;
    }

    /**
     * @param KEvrakTurleri $EvrakTuru
     * @return \FurkanMeclis\SuratKargo\Data\KEvrakAyar
     */
    public function setEvrakTuru($EvrakTuru)
    {
      $this->EvrakTuru = $EvrakTuru;
      return $this;
    }

    /**
     * @return KOdemSekliTipi
     */
    public function getOdemeSekliTipi()
    {
      return $this->OdemeSekliTipi;
    }

    /**
     * @param KOdemSekliTipi $OdemeSekliTipi
     * @return \FurkanMeclis\SuratKargo\Data\KEvrakAyar
     */
    public function setOdemeSekliTipi($OdemeSekliTipi)
    {
      $this->OdemeSekliTipi = $OdemeSekliTipi;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getIsKDVManual()
    {
      return $this->IsKDVManual;
    }

    /**
     * @param boolean $IsKDVManual
     * @return \FurkanMeclis\SuratKargo\Data\KEvrakAyar
     */
    public function setIsKDVManual($IsKDVManual)
    {
      $this->IsKDVManual = $IsKDVManual;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getIsFaturalasacak()
    {
      return $this->IsFaturalasacak;
    }

    /**
     * @param boolean $IsFaturalasacak
     * @return \FurkanMeclis\SuratKargo\Data\KEvrakAyar
     */
    public function setIsFaturalasacak($IsFaturalasacak)
    {
      $this->IsFaturalasacak = $IsFaturalasacak;
      return $this;
    }

    /**
     * @return KargoDurum
     */
    public function getKargoIlkDurum()
    {
      return $this->KargoIlkDurum;
    }

    /**
     * @param KargoDurum $KargoIlkDurum
     * @return \FurkanMeclis\SuratKargo\Data\KEvrakAyar
     */
    public function setKargoIlkDurum($KargoIlkDurum)
    {
      $this->KargoIlkDurum = $KargoIlkDurum;
      return $this;
    }

    /**
     * @return int
     */
    public function getAyarRengi()
    {
      return $this->AyarRengi;
    }

    /**
     * @param int $AyarRengi
     * @return \FurkanMeclis\SuratKargo\Data\KEvrakAyar
     */
    public function setAyarRengi($AyarRengi)
    {
      $this->AyarRengi = $AyarRengi;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getIsSatisEvraki()
    {
      return $this->IsSatisEvraki;
    }

    /**
     * @param boolean $IsSatisEvraki
     * @return \FurkanMeclis\SuratKargo\Data\KEvrakAyar
     */
    public function setIsSatisEvraki($IsSatisEvraki)
    {
      $this->IsSatisEvraki = $IsSatisEvraki;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getIsTahsilatSubesiSerbest()
    {
      return $this->IsTahsilatSubesiSerbest;
    }

    /**
     * @param boolean $IsTahsilatSubesiSerbest
     * @return \FurkanMeclis\SuratKargo\Data\KEvrakAyar
     */
    public function setIsTahsilatSubesiSerbest($IsTahsilatSubesiSerbest)
    {
      $this->IsTahsilatSubesiSerbest = $IsTahsilatSubesiSerbest;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getIsSonradanDegistirilebilir()
    {
      return $this->IsSonradanDegistirilebilir;
    }

    /**
     * @param boolean $IsSonradanDegistirilebilir
     * @return \FurkanMeclis\SuratKargo\Data\KEvrakAyar
     */
    public function setIsSonradanDegistirilebilir($IsSonradanDegistirilebilir)
    {
      $this->IsSonradanDegistirilebilir = $IsSonradanDegistirilebilir;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getIsHizmetSatirdanSecilecek()
    {
      return $this->IsHizmetSatirdanSecilecek;
    }

    /**
     * @param boolean $IsHizmetSatirdanSecilecek
     * @return \FurkanMeclis\SuratKargo\Data\KEvrakAyar
     */
    public function setIsHizmetSatirdanSecilecek($IsHizmetSatirdanSecilecek)
    {
      $this->IsHizmetSatirdanSecilecek = $IsHizmetSatirdanSecilecek;
      return $this;
    }

}
