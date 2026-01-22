<?php

namespace FurkanMeclis\SuratKargo\Data;

class KAracSeferAyak extends Entity
{

    /**
     * @var KAracKaraPointer $Arac
     */
    protected $Arac = null;

    /**
     * @var KSeferAyakDurum $Durum
     */
    protected $Durum = null;

    /**
     * @var KAracSeferPointer $AracSefer
     */
    protected $AracSefer = null;

    /**
     * @var KSurucuPointer $Surucu
     */
    protected $Surucu = null;

    /**
     * @var KPersonelPointer $Eleman
     */
    protected $Eleman = null;

    /**
     * @var string $IptalNeden
     */
    protected $IptalNeden = null;

    /**
     * @var KAracTuru $AracTuru
     */
    protected $AracTuru = null;

    /**
     * @var float $SeferSiraNo
     */
    protected $SeferSiraNo = null;

    /**
     * @var KSevkAdresPointer $KalkisYer
     */
    protected $KalkisYer = null;

    /**
     * @var KSubePointer $KalkisSube
     */
    protected $KalkisSube = null;

    /**
     * @var \DateTime $KalkisTar
     */
    protected $KalkisTar = null;

    /**
     * @var float $KalkisKm
     */
    protected $KalkisKm = null;

    /**
     * @var KHatNoktaPointer $KalkisHatNokta
     */
    protected $KalkisHatNokta = null;

    /**
     * @var KSubePointer $KalkisHatNoktaSube
     */
    protected $KalkisHatNoktaSube = null;

    /**
     * @var KSevkAdresPointer $VarisYer
     */
    protected $VarisYer = null;

    /**
     * @var KSubePointer $VarisSube
     */
    protected $VarisSube = null;

    /**
     * @var \DateTime $VarisTar
     */
    protected $VarisTar = null;

    /**
     * @var KHatNoktaPointer $VarisHatNokta
     */
    protected $VarisHatNokta = null;

    /**
     * @var KSubePointer $VarisHatNoktaSube
     */
    protected $VarisHatNoktaSube = null;

    /**
     * @var float $VarisKm
     */
    protected $VarisKm = null;

    /**
     * @var int $EskiVarisSube
     */
    protected $EskiVarisSube = null;

    /**
     * @var float $ToplamAdet
     */
    protected $ToplamAdet = null;

    /**
     * @var float $ToplamDesi
     */
    protected $ToplamDesi = null;

    /**
     * @var float $ToplamKG
     */
    protected $ToplamKG = null;

    /**
     * @var float $ToplamKargoTutari
     */
    protected $ToplamKargoTutari = null;

    /**
     * @var float $ToplamKgDesi
     */
    protected $ToplamKgDesi = null;

    /**
     * @var int $ToplamInenAdet
     */
    protected $ToplamInenAdet = null;

    /**
     * @var float $ToplamInenDesi
     */
    protected $ToplamInenDesi = null;

    /**
     * @var float $ToplamInenKG
     */
    protected $ToplamInenKG = null;

    /**
     * @var float $ToplamInenKargoTutari
     */
    protected $ToplamInenKargoTutari = null;

    /**
     * @var float $ToplamInenKgDesi
     */
    protected $ToplamInenKgDesi = null;

    /**
     * @var int $ToplamYuklenenAdet
     */
    protected $ToplamYuklenenAdet = null;

    /**
     * @var float $ToplamYuklenenDesi
     */
    protected $ToplamYuklenenDesi = null;

    /**
     * @var float $ToplamYuklenenKG
     */
    protected $ToplamYuklenenKG = null;

    /**
     * @var float $ToplamYuklenenKargoTutari
     */
    protected $ToplamYuklenenKargoTutari = null;

    /**
     * @var float $ToplamYuklenenKgDesi
     */
    protected $ToplamYuklenenKgDesi = null;

    /**
     * @var float $DolulukOraniKgDesi
     */
    protected $DolulukOraniKgDesi = null;

    /**
     * @var float $DolulukOraniDesi
     */
    protected $DolulukOraniDesi = null;

    /**
     * @var float $DolulukOraniKG
     */
    protected $DolulukOraniKG = null;

    /**
     * @var string $SeferMuhurNoArka1
     */
    protected $SeferMuhurNoArka1 = null;

    /**
     * @var string $SeferMuhurNoArka2
     */
    protected $SeferMuhurNoArka2 = null;

    /**
     * @var string $SeferMuhurNoSol1
     */
    protected $SeferMuhurNoSol1 = null;

    /**
     * @var string $SeferMuhurNoSol2
     */
    protected $SeferMuhurNoSol2 = null;

    /**
     * @var string $SeferMuhurNoSag1
     */
    protected $SeferMuhurNoSag1 = null;

    /**
     * @var string $SeferMuhurNoSag2
     */
    protected $SeferMuhurNoSag2 = null;

    /**
     * @var float $Mesafe
     */
    protected $Mesafe = null;

    /**
     * @var float $YapilanKm
     */
    protected $YapilanKm = null;

    /**
     * @var float $PlOrtalamaHiz
     */
    protected $PlOrtalamaHiz = null;

    /**
     * @var float $GrOrtalamaHiz
     */
    protected $GrOrtalamaHiz = null;

    /**
     * @var \DateTime $PlKalkisTar
     */
    protected $PlKalkisTar = null;

    /**
     * @var \DateTime $PlVarisTar
     */
    protected $PlVarisTar = null;

    /**
     * @var \DateTime $GrdenPlVarisTar
     */
    protected $GrdenPlVarisTar = null;

    /**
     * @var float $GrBekleme
     */
    protected $GrBekleme = null;

    /**
     * @var float $PlBekleme
     */
    protected $PlBekleme = null;

    /**
     * @var float $PlYolBekleme
     */
    protected $PlYolBekleme = null;

    /**
     * @var float $GrYolBekleme
     */
    protected $GrYolBekleme = null;

    /**
     * @var boolean $IsAciklamaGerek
     */
    protected $IsAciklamaGerek = null;

    /**
     * @var string $Aciklama
     */
    protected $Aciklama = null;

    /**
     * @var string $AciklamaLogin
     */
    protected $AciklamaLogin = null;

    /**
     * @var string $IzinLogin
     */
    protected $IzinLogin = null;

    /**
     * @var int $YazdirmaSayisi
     */
    protected $YazdirmaSayisi = null;

    /**
     * @param EntityReadState $ReadState
     * @param int $ObjId
     * @param boolean $Aktif
     * @param int $IsOther
     * @param boolean $usedObjIdForInsert
     * @param OncekiAylaraKayitGirisSiniriValidasyonAsamalari $ValidasyonAsamasi
     * @param boolean $KayitGirisSiniriKontroluUygula
     * @param KSeferAyakDurum $Durum
     * @param KAracTuru $AracTuru
     * @param float $SeferSiraNo
     * @param \DateTime $KalkisTar
     * @param float $KalkisKm
     * @param \DateTime $VarisTar
     * @param float $VarisKm
     * @param int $EskiVarisSube
     * @param float $ToplamAdet
     * @param float $ToplamDesi
     * @param float $ToplamKG
     * @param float $ToplamKargoTutari
     * @param float $ToplamKgDesi
     * @param int $ToplamInenAdet
     * @param float $ToplamInenDesi
     * @param float $ToplamInenKG
     * @param float $ToplamInenKargoTutari
     * @param float $ToplamInenKgDesi
     * @param int $ToplamYuklenenAdet
     * @param float $ToplamYuklenenDesi
     * @param float $ToplamYuklenenKG
     * @param float $ToplamYuklenenKargoTutari
     * @param float $ToplamYuklenenKgDesi
     * @param float $DolulukOraniKgDesi
     * @param float $DolulukOraniDesi
     * @param float $DolulukOraniKG
     * @param float $Mesafe
     * @param float $YapilanKm
     * @param float $PlOrtalamaHiz
     * @param float $GrOrtalamaHiz
     * @param \DateTime $PlKalkisTar
     * @param \DateTime $PlVarisTar
     * @param \DateTime $GrdenPlVarisTar
     * @param float $GrBekleme
     * @param float $PlBekleme
     * @param float $PlYolBekleme
     * @param float $GrYolBekleme
     * @param boolean $IsAciklamaGerek
     * @param int $YazdirmaSayisi
     */
    public function __construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula, $Durum, $AracTuru, $SeferSiraNo, \DateTime $KalkisTar, $KalkisKm, \DateTime $VarisTar, $VarisKm, $EskiVarisSube, $ToplamAdet, $ToplamDesi, $ToplamKG, $ToplamKargoTutari, $ToplamKgDesi, $ToplamInenAdet, $ToplamInenDesi, $ToplamInenKG, $ToplamInenKargoTutari, $ToplamInenKgDesi, $ToplamYuklenenAdet, $ToplamYuklenenDesi, $ToplamYuklenenKG, $ToplamYuklenenKargoTutari, $ToplamYuklenenKgDesi, $DolulukOraniKgDesi, $DolulukOraniDesi, $DolulukOraniKG, $Mesafe, $YapilanKm, $PlOrtalamaHiz, $GrOrtalamaHiz, \DateTime $PlKalkisTar, \DateTime $PlVarisTar, \DateTime $GrdenPlVarisTar, $GrBekleme, $PlBekleme, $PlYolBekleme, $GrYolBekleme, $IsAciklamaGerek, $YazdirmaSayisi)
    {
      parent::__construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula);
      $this->Durum = $Durum;
      $this->AracTuru = $AracTuru;
      $this->SeferSiraNo = $SeferSiraNo;
      $this->KalkisTar = $KalkisTar->format(\DateTime::ATOM);
      $this->KalkisKm = $KalkisKm;
      $this->VarisTar = $VarisTar->format(\DateTime::ATOM);
      $this->VarisKm = $VarisKm;
      $this->EskiVarisSube = $EskiVarisSube;
      $this->ToplamAdet = $ToplamAdet;
      $this->ToplamDesi = $ToplamDesi;
      $this->ToplamKG = $ToplamKG;
      $this->ToplamKargoTutari = $ToplamKargoTutari;
      $this->ToplamKgDesi = $ToplamKgDesi;
      $this->ToplamInenAdet = $ToplamInenAdet;
      $this->ToplamInenDesi = $ToplamInenDesi;
      $this->ToplamInenKG = $ToplamInenKG;
      $this->ToplamInenKargoTutari = $ToplamInenKargoTutari;
      $this->ToplamInenKgDesi = $ToplamInenKgDesi;
      $this->ToplamYuklenenAdet = $ToplamYuklenenAdet;
      $this->ToplamYuklenenDesi = $ToplamYuklenenDesi;
      $this->ToplamYuklenenKG = $ToplamYuklenenKG;
      $this->ToplamYuklenenKargoTutari = $ToplamYuklenenKargoTutari;
      $this->ToplamYuklenenKgDesi = $ToplamYuklenenKgDesi;
      $this->DolulukOraniKgDesi = $DolulukOraniKgDesi;
      $this->DolulukOraniDesi = $DolulukOraniDesi;
      $this->DolulukOraniKG = $DolulukOraniKG;
      $this->Mesafe = $Mesafe;
      $this->YapilanKm = $YapilanKm;
      $this->PlOrtalamaHiz = $PlOrtalamaHiz;
      $this->GrOrtalamaHiz = $GrOrtalamaHiz;
      $this->PlKalkisTar = $PlKalkisTar->format(\DateTime::ATOM);
      $this->PlVarisTar = $PlVarisTar->format(\DateTime::ATOM);
      $this->GrdenPlVarisTar = $GrdenPlVarisTar->format(\DateTime::ATOM);
      $this->GrBekleme = $GrBekleme;
      $this->PlBekleme = $PlBekleme;
      $this->PlYolBekleme = $PlYolBekleme;
      $this->GrYolBekleme = $GrYolBekleme;
      $this->IsAciklamaGerek = $IsAciklamaGerek;
      $this->YazdirmaSayisi = $YazdirmaSayisi;
    }

    /**
     * @return KAracKaraPointer
     */
    public function getArac()
    {
      return $this->Arac;
    }

    /**
     * @param KAracKaraPointer $Arac
     * @return \FurkanMeclis\SuratKargo\Data\KAracSeferAyak
     */
    public function setArac($Arac)
    {
      $this->Arac = $Arac;
      return $this;
    }

    /**
     * @return KSeferAyakDurum
     */
    public function getDurum()
    {
      return $this->Durum;
    }

    /**
     * @param KSeferAyakDurum $Durum
     * @return \FurkanMeclis\SuratKargo\Data\KAracSeferAyak
     */
    public function setDurum($Durum)
    {
      $this->Durum = $Durum;
      return $this;
    }

    /**
     * @return KAracSeferPointer
     */
    public function getAracSefer()
    {
      return $this->AracSefer;
    }

    /**
     * @param KAracSeferPointer $AracSefer
     * @return \FurkanMeclis\SuratKargo\Data\KAracSeferAyak
     */
    public function setAracSefer($AracSefer)
    {
      $this->AracSefer = $AracSefer;
      return $this;
    }

    /**
     * @return KSurucuPointer
     */
    public function getSurucu()
    {
      return $this->Surucu;
    }

    /**
     * @param KSurucuPointer $Surucu
     * @return \FurkanMeclis\SuratKargo\Data\KAracSeferAyak
     */
    public function setSurucu($Surucu)
    {
      $this->Surucu = $Surucu;
      return $this;
    }

    /**
     * @return KPersonelPointer
     */
    public function getEleman()
    {
      return $this->Eleman;
    }

    /**
     * @param KPersonelPointer $Eleman
     * @return \FurkanMeclis\SuratKargo\Data\KAracSeferAyak
     */
    public function setEleman($Eleman)
    {
      $this->Eleman = $Eleman;
      return $this;
    }

    /**
     * @return string
     */
    public function getIptalNeden()
    {
      return $this->IptalNeden;
    }

    /**
     * @param string $IptalNeden
     * @return \FurkanMeclis\SuratKargo\Data\KAracSeferAyak
     */
    public function setIptalNeden($IptalNeden)
    {
      $this->IptalNeden = $IptalNeden;
      return $this;
    }

    /**
     * @return KAracTuru
     */
    public function getAracTuru()
    {
      return $this->AracTuru;
    }

    /**
     * @param KAracTuru $AracTuru
     * @return \FurkanMeclis\SuratKargo\Data\KAracSeferAyak
     */
    public function setAracTuru($AracTuru)
    {
      $this->AracTuru = $AracTuru;
      return $this;
    }

    /**
     * @return float
     */
    public function getSeferSiraNo()
    {
      return $this->SeferSiraNo;
    }

    /**
     * @param float $SeferSiraNo
     * @return \FurkanMeclis\SuratKargo\Data\KAracSeferAyak
     */
    public function setSeferSiraNo($SeferSiraNo)
    {
      $this->SeferSiraNo = $SeferSiraNo;
      return $this;
    }

    /**
     * @return KSevkAdresPointer
     */
    public function getKalkisYer()
    {
      return $this->KalkisYer;
    }

    /**
     * @param KSevkAdresPointer $KalkisYer
     * @return \FurkanMeclis\SuratKargo\Data\KAracSeferAyak
     */
    public function setKalkisYer($KalkisYer)
    {
      $this->KalkisYer = $KalkisYer;
      return $this;
    }

    /**
     * @return KSubePointer
     */
    public function getKalkisSube()
    {
      return $this->KalkisSube;
    }

    /**
     * @param KSubePointer $KalkisSube
     * @return \FurkanMeclis\SuratKargo\Data\KAracSeferAyak
     */
    public function setKalkisSube($KalkisSube)
    {
      $this->KalkisSube = $KalkisSube;
      return $this;
    }

    /**
     * @return \DateTime
     */
    public function getKalkisTar()
    {
      if ($this->KalkisTar == null) {
        return null;
      } else {
        try {
          return new \DateTime($this->KalkisTar);
        } catch (\Exception $e) {
          return false;
        }
      }
    }

    /**
     * @param \DateTime $KalkisTar
     * @return \FurkanMeclis\SuratKargo\Data\KAracSeferAyak
     */
    public function setKalkisTar(\DateTime $KalkisTar)
    {
      $this->KalkisTar = $KalkisTar->format(\DateTime::ATOM);
      return $this;
    }

    /**
     * @return float
     */
    public function getKalkisKm()
    {
      return $this->KalkisKm;
    }

    /**
     * @param float $KalkisKm
     * @return \FurkanMeclis\SuratKargo\Data\KAracSeferAyak
     */
    public function setKalkisKm($KalkisKm)
    {
      $this->KalkisKm = $KalkisKm;
      return $this;
    }

    /**
     * @return KHatNoktaPointer
     */
    public function getKalkisHatNokta()
    {
      return $this->KalkisHatNokta;
    }

    /**
     * @param KHatNoktaPointer $KalkisHatNokta
     * @return \FurkanMeclis\SuratKargo\Data\KAracSeferAyak
     */
    public function setKalkisHatNokta($KalkisHatNokta)
    {
      $this->KalkisHatNokta = $KalkisHatNokta;
      return $this;
    }

    /**
     * @return KSubePointer
     */
    public function getKalkisHatNoktaSube()
    {
      return $this->KalkisHatNoktaSube;
    }

    /**
     * @param KSubePointer $KalkisHatNoktaSube
     * @return \FurkanMeclis\SuratKargo\Data\KAracSeferAyak
     */
    public function setKalkisHatNoktaSube($KalkisHatNoktaSube)
    {
      $this->KalkisHatNoktaSube = $KalkisHatNoktaSube;
      return $this;
    }

    /**
     * @return KSevkAdresPointer
     */
    public function getVarisYer()
    {
      return $this->VarisYer;
    }

    /**
     * @param KSevkAdresPointer $VarisYer
     * @return \FurkanMeclis\SuratKargo\Data\KAracSeferAyak
     */
    public function setVarisYer($VarisYer)
    {
      $this->VarisYer = $VarisYer;
      return $this;
    }

    /**
     * @return KSubePointer
     */
    public function getVarisSube()
    {
      return $this->VarisSube;
    }

    /**
     * @param KSubePointer $VarisSube
     * @return \FurkanMeclis\SuratKargo\Data\KAracSeferAyak
     */
    public function setVarisSube($VarisSube)
    {
      $this->VarisSube = $VarisSube;
      return $this;
    }

    /**
     * @return \DateTime
     */
    public function getVarisTar()
    {
      if ($this->VarisTar == null) {
        return null;
      } else {
        try {
          return new \DateTime($this->VarisTar);
        } catch (\Exception $e) {
          return false;
        }
      }
    }

    /**
     * @param \DateTime $VarisTar
     * @return \FurkanMeclis\SuratKargo\Data\KAracSeferAyak
     */
    public function setVarisTar(\DateTime $VarisTar)
    {
      $this->VarisTar = $VarisTar->format(\DateTime::ATOM);
      return $this;
    }

    /**
     * @return KHatNoktaPointer
     */
    public function getVarisHatNokta()
    {
      return $this->VarisHatNokta;
    }

    /**
     * @param KHatNoktaPointer $VarisHatNokta
     * @return \FurkanMeclis\SuratKargo\Data\KAracSeferAyak
     */
    public function setVarisHatNokta($VarisHatNokta)
    {
      $this->VarisHatNokta = $VarisHatNokta;
      return $this;
    }

    /**
     * @return KSubePointer
     */
    public function getVarisHatNoktaSube()
    {
      return $this->VarisHatNoktaSube;
    }

    /**
     * @param KSubePointer $VarisHatNoktaSube
     * @return \FurkanMeclis\SuratKargo\Data\KAracSeferAyak
     */
    public function setVarisHatNoktaSube($VarisHatNoktaSube)
    {
      $this->VarisHatNoktaSube = $VarisHatNoktaSube;
      return $this;
    }

    /**
     * @return float
     */
    public function getVarisKm()
    {
      return $this->VarisKm;
    }

    /**
     * @param float $VarisKm
     * @return \FurkanMeclis\SuratKargo\Data\KAracSeferAyak
     */
    public function setVarisKm($VarisKm)
    {
      $this->VarisKm = $VarisKm;
      return $this;
    }

    /**
     * @return int
     */
    public function getEskiVarisSube()
    {
      return $this->EskiVarisSube;
    }

    /**
     * @param int $EskiVarisSube
     * @return \FurkanMeclis\SuratKargo\Data\KAracSeferAyak
     */
    public function setEskiVarisSube($EskiVarisSube)
    {
      $this->EskiVarisSube = $EskiVarisSube;
      return $this;
    }

    /**
     * @return float
     */
    public function getToplamAdet()
    {
      return $this->ToplamAdet;
    }

    /**
     * @param float $ToplamAdet
     * @return \FurkanMeclis\SuratKargo\Data\KAracSeferAyak
     */
    public function setToplamAdet($ToplamAdet)
    {
      $this->ToplamAdet = $ToplamAdet;
      return $this;
    }

    /**
     * @return float
     */
    public function getToplamDesi()
    {
      return $this->ToplamDesi;
    }

    /**
     * @param float $ToplamDesi
     * @return \FurkanMeclis\SuratKargo\Data\KAracSeferAyak
     */
    public function setToplamDesi($ToplamDesi)
    {
      $this->ToplamDesi = $ToplamDesi;
      return $this;
    }

    /**
     * @return float
     */
    public function getToplamKG()
    {
      return $this->ToplamKG;
    }

    /**
     * @param float $ToplamKG
     * @return \FurkanMeclis\SuratKargo\Data\KAracSeferAyak
     */
    public function setToplamKG($ToplamKG)
    {
      $this->ToplamKG = $ToplamKG;
      return $this;
    }

    /**
     * @return float
     */
    public function getToplamKargoTutari()
    {
      return $this->ToplamKargoTutari;
    }

    /**
     * @param float $ToplamKargoTutari
     * @return \FurkanMeclis\SuratKargo\Data\KAracSeferAyak
     */
    public function setToplamKargoTutari($ToplamKargoTutari)
    {
      $this->ToplamKargoTutari = $ToplamKargoTutari;
      return $this;
    }

    /**
     * @return float
     */
    public function getToplamKgDesi()
    {
      return $this->ToplamKgDesi;
    }

    /**
     * @param float $ToplamKgDesi
     * @return \FurkanMeclis\SuratKargo\Data\KAracSeferAyak
     */
    public function setToplamKgDesi($ToplamKgDesi)
    {
      $this->ToplamKgDesi = $ToplamKgDesi;
      return $this;
    }

    /**
     * @return int
     */
    public function getToplamInenAdet()
    {
      return $this->ToplamInenAdet;
    }

    /**
     * @param int $ToplamInenAdet
     * @return \FurkanMeclis\SuratKargo\Data\KAracSeferAyak
     */
    public function setToplamInenAdet($ToplamInenAdet)
    {
      $this->ToplamInenAdet = $ToplamInenAdet;
      return $this;
    }

    /**
     * @return float
     */
    public function getToplamInenDesi()
    {
      return $this->ToplamInenDesi;
    }

    /**
     * @param float $ToplamInenDesi
     * @return \FurkanMeclis\SuratKargo\Data\KAracSeferAyak
     */
    public function setToplamInenDesi($ToplamInenDesi)
    {
      $this->ToplamInenDesi = $ToplamInenDesi;
      return $this;
    }

    /**
     * @return float
     */
    public function getToplamInenKG()
    {
      return $this->ToplamInenKG;
    }

    /**
     * @param float $ToplamInenKG
     * @return \FurkanMeclis\SuratKargo\Data\KAracSeferAyak
     */
    public function setToplamInenKG($ToplamInenKG)
    {
      $this->ToplamInenKG = $ToplamInenKG;
      return $this;
    }

    /**
     * @return float
     */
    public function getToplamInenKargoTutari()
    {
      return $this->ToplamInenKargoTutari;
    }

    /**
     * @param float $ToplamInenKargoTutari
     * @return \FurkanMeclis\SuratKargo\Data\KAracSeferAyak
     */
    public function setToplamInenKargoTutari($ToplamInenKargoTutari)
    {
      $this->ToplamInenKargoTutari = $ToplamInenKargoTutari;
      return $this;
    }

    /**
     * @return float
     */
    public function getToplamInenKgDesi()
    {
      return $this->ToplamInenKgDesi;
    }

    /**
     * @param float $ToplamInenKgDesi
     * @return \FurkanMeclis\SuratKargo\Data\KAracSeferAyak
     */
    public function setToplamInenKgDesi($ToplamInenKgDesi)
    {
      $this->ToplamInenKgDesi = $ToplamInenKgDesi;
      return $this;
    }

    /**
     * @return int
     */
    public function getToplamYuklenenAdet()
    {
      return $this->ToplamYuklenenAdet;
    }

    /**
     * @param int $ToplamYuklenenAdet
     * @return \FurkanMeclis\SuratKargo\Data\KAracSeferAyak
     */
    public function setToplamYuklenenAdet($ToplamYuklenenAdet)
    {
      $this->ToplamYuklenenAdet = $ToplamYuklenenAdet;
      return $this;
    }

    /**
     * @return float
     */
    public function getToplamYuklenenDesi()
    {
      return $this->ToplamYuklenenDesi;
    }

    /**
     * @param float $ToplamYuklenenDesi
     * @return \FurkanMeclis\SuratKargo\Data\KAracSeferAyak
     */
    public function setToplamYuklenenDesi($ToplamYuklenenDesi)
    {
      $this->ToplamYuklenenDesi = $ToplamYuklenenDesi;
      return $this;
    }

    /**
     * @return float
     */
    public function getToplamYuklenenKG()
    {
      return $this->ToplamYuklenenKG;
    }

    /**
     * @param float $ToplamYuklenenKG
     * @return \FurkanMeclis\SuratKargo\Data\KAracSeferAyak
     */
    public function setToplamYuklenenKG($ToplamYuklenenKG)
    {
      $this->ToplamYuklenenKG = $ToplamYuklenenKG;
      return $this;
    }

    /**
     * @return float
     */
    public function getToplamYuklenenKargoTutari()
    {
      return $this->ToplamYuklenenKargoTutari;
    }

    /**
     * @param float $ToplamYuklenenKargoTutari
     * @return \FurkanMeclis\SuratKargo\Data\KAracSeferAyak
     */
    public function setToplamYuklenenKargoTutari($ToplamYuklenenKargoTutari)
    {
      $this->ToplamYuklenenKargoTutari = $ToplamYuklenenKargoTutari;
      return $this;
    }

    /**
     * @return float
     */
    public function getToplamYuklenenKgDesi()
    {
      return $this->ToplamYuklenenKgDesi;
    }

    /**
     * @param float $ToplamYuklenenKgDesi
     * @return \FurkanMeclis\SuratKargo\Data\KAracSeferAyak
     */
    public function setToplamYuklenenKgDesi($ToplamYuklenenKgDesi)
    {
      $this->ToplamYuklenenKgDesi = $ToplamYuklenenKgDesi;
      return $this;
    }

    /**
     * @return float
     */
    public function getDolulukOraniKgDesi()
    {
      return $this->DolulukOraniKgDesi;
    }

    /**
     * @param float $DolulukOraniKgDesi
     * @return \FurkanMeclis\SuratKargo\Data\KAracSeferAyak
     */
    public function setDolulukOraniKgDesi($DolulukOraniKgDesi)
    {
      $this->DolulukOraniKgDesi = $DolulukOraniKgDesi;
      return $this;
    }

    /**
     * @return float
     */
    public function getDolulukOraniDesi()
    {
      return $this->DolulukOraniDesi;
    }

    /**
     * @param float $DolulukOraniDesi
     * @return \FurkanMeclis\SuratKargo\Data\KAracSeferAyak
     */
    public function setDolulukOraniDesi($DolulukOraniDesi)
    {
      $this->DolulukOraniDesi = $DolulukOraniDesi;
      return $this;
    }

    /**
     * @return float
     */
    public function getDolulukOraniKG()
    {
      return $this->DolulukOraniKG;
    }

    /**
     * @param float $DolulukOraniKG
     * @return \FurkanMeclis\SuratKargo\Data\KAracSeferAyak
     */
    public function setDolulukOraniKG($DolulukOraniKG)
    {
      $this->DolulukOraniKG = $DolulukOraniKG;
      return $this;
    }

    /**
     * @return string
     */
    public function getSeferMuhurNoArka1()
    {
      return $this->SeferMuhurNoArka1;
    }

    /**
     * @param string $SeferMuhurNoArka1
     * @return \FurkanMeclis\SuratKargo\Data\KAracSeferAyak
     */
    public function setSeferMuhurNoArka1($SeferMuhurNoArka1)
    {
      $this->SeferMuhurNoArka1 = $SeferMuhurNoArka1;
      return $this;
    }

    /**
     * @return string
     */
    public function getSeferMuhurNoArka2()
    {
      return $this->SeferMuhurNoArka2;
    }

    /**
     * @param string $SeferMuhurNoArka2
     * @return \FurkanMeclis\SuratKargo\Data\KAracSeferAyak
     */
    public function setSeferMuhurNoArka2($SeferMuhurNoArka2)
    {
      $this->SeferMuhurNoArka2 = $SeferMuhurNoArka2;
      return $this;
    }

    /**
     * @return string
     */
    public function getSeferMuhurNoSol1()
    {
      return $this->SeferMuhurNoSol1;
    }

    /**
     * @param string $SeferMuhurNoSol1
     * @return \FurkanMeclis\SuratKargo\Data\KAracSeferAyak
     */
    public function setSeferMuhurNoSol1($SeferMuhurNoSol1)
    {
      $this->SeferMuhurNoSol1 = $SeferMuhurNoSol1;
      return $this;
    }

    /**
     * @return string
     */
    public function getSeferMuhurNoSol2()
    {
      return $this->SeferMuhurNoSol2;
    }

    /**
     * @param string $SeferMuhurNoSol2
     * @return \FurkanMeclis\SuratKargo\Data\KAracSeferAyak
     */
    public function setSeferMuhurNoSol2($SeferMuhurNoSol2)
    {
      $this->SeferMuhurNoSol2 = $SeferMuhurNoSol2;
      return $this;
    }

    /**
     * @return string
     */
    public function getSeferMuhurNoSag1()
    {
      return $this->SeferMuhurNoSag1;
    }

    /**
     * @param string $SeferMuhurNoSag1
     * @return \FurkanMeclis\SuratKargo\Data\KAracSeferAyak
     */
    public function setSeferMuhurNoSag1($SeferMuhurNoSag1)
    {
      $this->SeferMuhurNoSag1 = $SeferMuhurNoSag1;
      return $this;
    }

    /**
     * @return string
     */
    public function getSeferMuhurNoSag2()
    {
      return $this->SeferMuhurNoSag2;
    }

    /**
     * @param string $SeferMuhurNoSag2
     * @return \FurkanMeclis\SuratKargo\Data\KAracSeferAyak
     */
    public function setSeferMuhurNoSag2($SeferMuhurNoSag2)
    {
      $this->SeferMuhurNoSag2 = $SeferMuhurNoSag2;
      return $this;
    }

    /**
     * @return float
     */
    public function getMesafe()
    {
      return $this->Mesafe;
    }

    /**
     * @param float $Mesafe
     * @return \FurkanMeclis\SuratKargo\Data\KAracSeferAyak
     */
    public function setMesafe($Mesafe)
    {
      $this->Mesafe = $Mesafe;
      return $this;
    }

    /**
     * @return float
     */
    public function getYapilanKm()
    {
      return $this->YapilanKm;
    }

    /**
     * @param float $YapilanKm
     * @return \FurkanMeclis\SuratKargo\Data\KAracSeferAyak
     */
    public function setYapilanKm($YapilanKm)
    {
      $this->YapilanKm = $YapilanKm;
      return $this;
    }

    /**
     * @return float
     */
    public function getPlOrtalamaHiz()
    {
      return $this->PlOrtalamaHiz;
    }

    /**
     * @param float $PlOrtalamaHiz
     * @return \FurkanMeclis\SuratKargo\Data\KAracSeferAyak
     */
    public function setPlOrtalamaHiz($PlOrtalamaHiz)
    {
      $this->PlOrtalamaHiz = $PlOrtalamaHiz;
      return $this;
    }

    /**
     * @return float
     */
    public function getGrOrtalamaHiz()
    {
      return $this->GrOrtalamaHiz;
    }

    /**
     * @param float $GrOrtalamaHiz
     * @return \FurkanMeclis\SuratKargo\Data\KAracSeferAyak
     */
    public function setGrOrtalamaHiz($GrOrtalamaHiz)
    {
      $this->GrOrtalamaHiz = $GrOrtalamaHiz;
      return $this;
    }

    /**
     * @return \DateTime
     */
    public function getPlKalkisTar()
    {
      if ($this->PlKalkisTar == null) {
        return null;
      } else {
        try {
          return new \DateTime($this->PlKalkisTar);
        } catch (\Exception $e) {
          return false;
        }
      }
    }

    /**
     * @param \DateTime $PlKalkisTar
     * @return \FurkanMeclis\SuratKargo\Data\KAracSeferAyak
     */
    public function setPlKalkisTar(\DateTime $PlKalkisTar)
    {
      $this->PlKalkisTar = $PlKalkisTar->format(\DateTime::ATOM);
      return $this;
    }

    /**
     * @return \DateTime
     */
    public function getPlVarisTar()
    {
      if ($this->PlVarisTar == null) {
        return null;
      } else {
        try {
          return new \DateTime($this->PlVarisTar);
        } catch (\Exception $e) {
          return false;
        }
      }
    }

    /**
     * @param \DateTime $PlVarisTar
     * @return \FurkanMeclis\SuratKargo\Data\KAracSeferAyak
     */
    public function setPlVarisTar(\DateTime $PlVarisTar)
    {
      $this->PlVarisTar = $PlVarisTar->format(\DateTime::ATOM);
      return $this;
    }

    /**
     * @return \DateTime
     */
    public function getGrdenPlVarisTar()
    {
      if ($this->GrdenPlVarisTar == null) {
        return null;
      } else {
        try {
          return new \DateTime($this->GrdenPlVarisTar);
        } catch (\Exception $e) {
          return false;
        }
      }
    }

    /**
     * @param \DateTime $GrdenPlVarisTar
     * @return \FurkanMeclis\SuratKargo\Data\KAracSeferAyak
     */
    public function setGrdenPlVarisTar(\DateTime $GrdenPlVarisTar)
    {
      $this->GrdenPlVarisTar = $GrdenPlVarisTar->format(\DateTime::ATOM);
      return $this;
    }

    /**
     * @return float
     */
    public function getGrBekleme()
    {
      return $this->GrBekleme;
    }

    /**
     * @param float $GrBekleme
     * @return \FurkanMeclis\SuratKargo\Data\KAracSeferAyak
     */
    public function setGrBekleme($GrBekleme)
    {
      $this->GrBekleme = $GrBekleme;
      return $this;
    }

    /**
     * @return float
     */
    public function getPlBekleme()
    {
      return $this->PlBekleme;
    }

    /**
     * @param float $PlBekleme
     * @return \FurkanMeclis\SuratKargo\Data\KAracSeferAyak
     */
    public function setPlBekleme($PlBekleme)
    {
      $this->PlBekleme = $PlBekleme;
      return $this;
    }

    /**
     * @return float
     */
    public function getPlYolBekleme()
    {
      return $this->PlYolBekleme;
    }

    /**
     * @param float $PlYolBekleme
     * @return \FurkanMeclis\SuratKargo\Data\KAracSeferAyak
     */
    public function setPlYolBekleme($PlYolBekleme)
    {
      $this->PlYolBekleme = $PlYolBekleme;
      return $this;
    }

    /**
     * @return float
     */
    public function getGrYolBekleme()
    {
      return $this->GrYolBekleme;
    }

    /**
     * @param float $GrYolBekleme
     * @return \FurkanMeclis\SuratKargo\Data\KAracSeferAyak
     */
    public function setGrYolBekleme($GrYolBekleme)
    {
      $this->GrYolBekleme = $GrYolBekleme;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getIsAciklamaGerek()
    {
      return $this->IsAciklamaGerek;
    }

    /**
     * @param boolean $IsAciklamaGerek
     * @return \FurkanMeclis\SuratKargo\Data\KAracSeferAyak
     */
    public function setIsAciklamaGerek($IsAciklamaGerek)
    {
      $this->IsAciklamaGerek = $IsAciklamaGerek;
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
     * @return \FurkanMeclis\SuratKargo\Data\KAracSeferAyak
     */
    public function setAciklama($Aciklama)
    {
      $this->Aciklama = $Aciklama;
      return $this;
    }

    /**
     * @return string
     */
    public function getAciklamaLogin()
    {
      return $this->AciklamaLogin;
    }

    /**
     * @param string $AciklamaLogin
     * @return \FurkanMeclis\SuratKargo\Data\KAracSeferAyak
     */
    public function setAciklamaLogin($AciklamaLogin)
    {
      $this->AciklamaLogin = $AciklamaLogin;
      return $this;
    }

    /**
     * @return string
     */
    public function getIzinLogin()
    {
      return $this->IzinLogin;
    }

    /**
     * @param string $IzinLogin
     * @return \FurkanMeclis\SuratKargo\Data\KAracSeferAyak
     */
    public function setIzinLogin($IzinLogin)
    {
      $this->IzinLogin = $IzinLogin;
      return $this;
    }

    /**
     * @return int
     */
    public function getYazdirmaSayisi()
    {
      return $this->YazdirmaSayisi;
    }

    /**
     * @param int $YazdirmaSayisi
     * @return \FurkanMeclis\SuratKargo\Data\KAracSeferAyak
     */
    public function setYazdirmaSayisi($YazdirmaSayisi)
    {
      $this->YazdirmaSayisi = $YazdirmaSayisi;
      return $this;
    }

}
