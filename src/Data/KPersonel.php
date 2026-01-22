<?php

namespace FurkanMeclis\SuratKargo\Data;

class KPersonel extends KPersonelBase
{

    /**
     * @var KullaniciPointer $Kullanici
     */
    protected $Kullanici = null;

    /**
     * @param EntityReadState $ReadState
     * @param int $ObjId
     * @param boolean $Aktif
     * @param int $IsOther
     * @param boolean $usedObjIdForInsert
     * @param OncekiAylaraKayitGirisSiniriValidasyonAsamalari $ValidasyonAsamasi
     * @param boolean $KayitGirisSiniriKontroluUygula
     * @param \DateTime $GrubaGirisTarihi
     * @param \DateTime $PersonelinKidemi
     * @param int $TCKimlikNo
     * @param KPersonelGirisCikisEnum $SonHareketTip
     * @param \DateTime $SonHareketTarihi
     * @param \DateTime $IzinHakEdisTarihi
     * @param \DateTime $tempTarih
     * @param KElemanDurum $GorevDurum
     * @param int $SP_KullaniciObjId
     * @param \DateTime $DogumTarihi
     * @param \DateTime $EvlilikTarihi
     * @param \DateTime $SskTarihi
     * @param \DateTime $SonIslemZamani
     * @param \DateTime $PasifEdilecekTarih
     */
    public function __construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula, \DateTime $GrubaGirisTarihi, \DateTime $PersonelinKidemi, $TCKimlikNo, $SonHareketTip, \DateTime $SonHareketTarihi, \DateTime $IzinHakEdisTarihi, \DateTime $tempTarih, $GorevDurum, $SP_KullaniciObjId, \DateTime $DogumTarihi, \DateTime $EvlilikTarihi, \DateTime $SskTarihi, \DateTime $SonIslemZamani, \DateTime $PasifEdilecekTarih)
    {
      parent::__construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula, $GrubaGirisTarihi, $PersonelinKidemi, $TCKimlikNo, $SonHareketTip, $SonHareketTarihi, $IzinHakEdisTarihi, $tempTarih, $GorevDurum, $SP_KullaniciObjId, $DogumTarihi, $EvlilikTarihi, $SskTarihi, $SonIslemZamani, $PasifEdilecekTarih);
    }

    /**
     * @return KullaniciPointer
     */
    public function getKullanici()
    {
      return $this->Kullanici;
    }

    /**
     * @param KullaniciPointer $Kullanici
     * @return \FurkanMeclis\SuratKargo\Data\KPersonel
     */
    public function setKullanici($Kullanici)
    {
      $this->Kullanici = $Kullanici;
      return $this;
    }

}
