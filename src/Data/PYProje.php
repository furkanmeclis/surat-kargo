<?php

namespace FurkanMeclis\SuratKargo\Data;

class PYProje extends SerendipEntity
{

    /**
     * @var GrupPointer $TicariIslemGrubu
     */
    protected $TicariIslemGrubu = null;

    /**
     * @var ProjeDurumu $Durumu
     */
    protected $Durumu = null;

    /**
     * @var ProjeTuru $Tur
     */
    protected $Tur = null;

    /**
     * @var boolean $MalIcerikli
     */
    protected $MalIcerikli = null;

    /**
     * @var boolean $BakimIcerikli
     */
    protected $BakimIcerikli = null;

    /**
     * @var boolean $HizmetIcerikli
     */
    protected $HizmetIcerikli = null;

    /**
     * @var boolean $IsGucuIcerikli
     */
    protected $IsGucuIcerikli = null;

    /**
     * @var string $Kodu
     */
    protected $Kodu = null;

    /**
     * @var string $Adi
     */
    protected $Adi = null;

    /**
     * @var string $ProjeSorumluPersonelNo
     */
    protected $ProjeSorumluPersonelNo = null;

    /**
     * @var string $ProjeSorumluAdi
     */
    protected $ProjeSorumluAdi = null;

    /**
     * @var string $ProjeSorumluSoyadi
     */
    protected $ProjeSorumluSoyadi = null;

    /**
     * @var string $Aciklama
     */
    protected $Aciklama = null;

    /**
     * @var string $EkapNo
     */
    protected $EkapNo = null;

    /**
     * @var MLYPersonelFaaliyetPointer $SorumluKullanici
     */
    protected $SorumluKullanici = null;

    /**
     * @var CariHesabiPointer $ProjeCari
     */
    protected $ProjeCari = null;

    /**
     * @var \DateTime $SozlesmeTarihi
     */
    protected $SozlesmeTarihi = null;

    /**
     * @var \DateTime $BaslamaTarihi
     */
    protected $BaslamaTarihi = null;

    /**
     * @var \DateTime $BitirmeTarihi
     */
    protected $BitirmeTarihi = null;

    /**
     * @var \DateTime $IhaleTarihi
     */
    protected $IhaleTarihi = null;

    /**
     * @var \DateTime $TahKurulumTarihi
     */
    protected $TahKurulumTarihi = null;

    /**
     * @var \DateTime $GercKurulumTarihi
     */
    protected $GercKurulumTarihi = null;

    /**
     * @var \DateTime $TahTeslimTarihi
     */
    protected $TahTeslimTarihi = null;

    /**
     * @var \DateTime $GercTeslimTarihi
     */
    protected $GercTeslimTarihi = null;

    /**
     * @var \DateTime $TahTahsilatTarihi
     */
    protected $TahTahsilatTarihi = null;

    /**
     * @var \DateTime $GercTahsilatTarihi
     */
    protected $GercTahsilatTarihi = null;

    /**
     * @var \DateTime $KesinKabulTarihi
     */
    protected $KesinKabulTarihi = null;

    /**
     * @var DovizliTutar $SatisBedeli
     */
    protected $SatisBedeli = null;

    /**
     * @var DovizliTutar $MaliyetBedeli
     */
    protected $MaliyetBedeli = null;

    /**
     * @var float $KarlilikOrani
     */
    protected $KarlilikOrani = null;

    /**
     * @var int $KisiSayisi
     */
    protected $KisiSayisi = null;

    /**
     * @var string $IptalNedeni
     */
    protected $IptalNedeni = null;

    /**
     * @var DovizliTutar $TahminiDestekBedeli
     */
    protected $TahminiDestekBedeli = null;

    /**
     * @var DovizliTutar $TahminiKurulumBedeli
     */
    protected $TahminiKurulumBedeli = null;

    /**
     * @var float $KikOrani
     */
    protected $KikOrani = null;

    /**
     * @var float $DamgaVergisiOrani
     */
    protected $DamgaVergisiOrani = null;

    /**
     * @var float $KararPuluOrani
     */
    protected $KararPuluOrani = null;

    /**
     * @param EntityReadState $ReadState
     * @param int $ObjId
     * @param boolean $Aktif
     * @param int $IsOther
     * @param boolean $usedObjIdForInsert
     * @param OncekiAylaraKayitGirisSiniriValidasyonAsamalari $ValidasyonAsamasi
     * @param boolean $KayitGirisSiniriKontroluUygula
     * @param ProjeDurumu $Durumu
     * @param ProjeTuru $Tur
     * @param boolean $MalIcerikli
     * @param boolean $BakimIcerikli
     * @param boolean $HizmetIcerikli
     * @param boolean $IsGucuIcerikli
     * @param \DateTime $SozlesmeTarihi
     * @param \DateTime $BaslamaTarihi
     * @param \DateTime $BitirmeTarihi
     * @param \DateTime $IhaleTarihi
     * @param \DateTime $TahKurulumTarihi
     * @param \DateTime $GercKurulumTarihi
     * @param \DateTime $TahTeslimTarihi
     * @param \DateTime $GercTeslimTarihi
     * @param \DateTime $TahTahsilatTarihi
     * @param \DateTime $GercTahsilatTarihi
     * @param \DateTime $KesinKabulTarihi
     * @param float $KarlilikOrani
     * @param int $KisiSayisi
     * @param float $KikOrani
     * @param float $DamgaVergisiOrani
     * @param float $KararPuluOrani
     */
    public function __construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula, $Durumu, $Tur, $MalIcerikli, $BakimIcerikli, $HizmetIcerikli, $IsGucuIcerikli, \DateTime $SozlesmeTarihi, \DateTime $BaslamaTarihi, \DateTime $BitirmeTarihi, \DateTime $IhaleTarihi, \DateTime $TahKurulumTarihi, \DateTime $GercKurulumTarihi, \DateTime $TahTeslimTarihi, \DateTime $GercTeslimTarihi, \DateTime $TahTahsilatTarihi, \DateTime $GercTahsilatTarihi, \DateTime $KesinKabulTarihi, $KarlilikOrani, $KisiSayisi, $KikOrani, $DamgaVergisiOrani, $KararPuluOrani)
    {
      parent::__construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula);
      $this->Durumu = $Durumu;
      $this->Tur = $Tur;
      $this->MalIcerikli = $MalIcerikli;
      $this->BakimIcerikli = $BakimIcerikli;
      $this->HizmetIcerikli = $HizmetIcerikli;
      $this->IsGucuIcerikli = $IsGucuIcerikli;
      $this->SozlesmeTarihi = $SozlesmeTarihi->format(\DateTime::ATOM);
      $this->BaslamaTarihi = $BaslamaTarihi->format(\DateTime::ATOM);
      $this->BitirmeTarihi = $BitirmeTarihi->format(\DateTime::ATOM);
      $this->IhaleTarihi = $IhaleTarihi->format(\DateTime::ATOM);
      $this->TahKurulumTarihi = $TahKurulumTarihi->format(\DateTime::ATOM);
      $this->GercKurulumTarihi = $GercKurulumTarihi->format(\DateTime::ATOM);
      $this->TahTeslimTarihi = $TahTeslimTarihi->format(\DateTime::ATOM);
      $this->GercTeslimTarihi = $GercTeslimTarihi->format(\DateTime::ATOM);
      $this->TahTahsilatTarihi = $TahTahsilatTarihi->format(\DateTime::ATOM);
      $this->GercTahsilatTarihi = $GercTahsilatTarihi->format(\DateTime::ATOM);
      $this->KesinKabulTarihi = $KesinKabulTarihi->format(\DateTime::ATOM);
      $this->KarlilikOrani = $KarlilikOrani;
      $this->KisiSayisi = $KisiSayisi;
      $this->KikOrani = $KikOrani;
      $this->DamgaVergisiOrani = $DamgaVergisiOrani;
      $this->KararPuluOrani = $KararPuluOrani;
    }

    /**
     * @return GrupPointer
     */
    public function getTicariIslemGrubu()
    {
      return $this->TicariIslemGrubu;
    }

    /**
     * @param GrupPointer $TicariIslemGrubu
     * @return \FurkanMeclis\SuratKargo\Data\PYProje
     */
    public function setTicariIslemGrubu($TicariIslemGrubu)
    {
      $this->TicariIslemGrubu = $TicariIslemGrubu;
      return $this;
    }

    /**
     * @return ProjeDurumu
     */
    public function getDurumu()
    {
      return $this->Durumu;
    }

    /**
     * @param ProjeDurumu $Durumu
     * @return \FurkanMeclis\SuratKargo\Data\PYProje
     */
    public function setDurumu($Durumu)
    {
      $this->Durumu = $Durumu;
      return $this;
    }

    /**
     * @return ProjeTuru
     */
    public function getTur()
    {
      return $this->Tur;
    }

    /**
     * @param ProjeTuru $Tur
     * @return \FurkanMeclis\SuratKargo\Data\PYProje
     */
    public function setTur($Tur)
    {
      $this->Tur = $Tur;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getMalIcerikli()
    {
      return $this->MalIcerikli;
    }

    /**
     * @param boolean $MalIcerikli
     * @return \FurkanMeclis\SuratKargo\Data\PYProje
     */
    public function setMalIcerikli($MalIcerikli)
    {
      $this->MalIcerikli = $MalIcerikli;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getBakimIcerikli()
    {
      return $this->BakimIcerikli;
    }

    /**
     * @param boolean $BakimIcerikli
     * @return \FurkanMeclis\SuratKargo\Data\PYProje
     */
    public function setBakimIcerikli($BakimIcerikli)
    {
      $this->BakimIcerikli = $BakimIcerikli;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getHizmetIcerikli()
    {
      return $this->HizmetIcerikli;
    }

    /**
     * @param boolean $HizmetIcerikli
     * @return \FurkanMeclis\SuratKargo\Data\PYProje
     */
    public function setHizmetIcerikli($HizmetIcerikli)
    {
      $this->HizmetIcerikli = $HizmetIcerikli;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getIsGucuIcerikli()
    {
      return $this->IsGucuIcerikli;
    }

    /**
     * @param boolean $IsGucuIcerikli
     * @return \FurkanMeclis\SuratKargo\Data\PYProje
     */
    public function setIsGucuIcerikli($IsGucuIcerikli)
    {
      $this->IsGucuIcerikli = $IsGucuIcerikli;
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
     * @return \FurkanMeclis\SuratKargo\Data\PYProje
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
     * @return \FurkanMeclis\SuratKargo\Data\PYProje
     */
    public function setAdi($Adi)
    {
      $this->Adi = $Adi;
      return $this;
    }

    /**
     * @return string
     */
    public function getProjeSorumluPersonelNo()
    {
      return $this->ProjeSorumluPersonelNo;
    }

    /**
     * @param string $ProjeSorumluPersonelNo
     * @return \FurkanMeclis\SuratKargo\Data\PYProje
     */
    public function setProjeSorumluPersonelNo($ProjeSorumluPersonelNo)
    {
      $this->ProjeSorumluPersonelNo = $ProjeSorumluPersonelNo;
      return $this;
    }

    /**
     * @return string
     */
    public function getProjeSorumluAdi()
    {
      return $this->ProjeSorumluAdi;
    }

    /**
     * @param string $ProjeSorumluAdi
     * @return \FurkanMeclis\SuratKargo\Data\PYProje
     */
    public function setProjeSorumluAdi($ProjeSorumluAdi)
    {
      $this->ProjeSorumluAdi = $ProjeSorumluAdi;
      return $this;
    }

    /**
     * @return string
     */
    public function getProjeSorumluSoyadi()
    {
      return $this->ProjeSorumluSoyadi;
    }

    /**
     * @param string $ProjeSorumluSoyadi
     * @return \FurkanMeclis\SuratKargo\Data\PYProje
     */
    public function setProjeSorumluSoyadi($ProjeSorumluSoyadi)
    {
      $this->ProjeSorumluSoyadi = $ProjeSorumluSoyadi;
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
     * @return \FurkanMeclis\SuratKargo\Data\PYProje
     */
    public function setAciklama($Aciklama)
    {
      $this->Aciklama = $Aciklama;
      return $this;
    }

    /**
     * @return string
     */
    public function getEkapNo()
    {
      return $this->EkapNo;
    }

    /**
     * @param string $EkapNo
     * @return \FurkanMeclis\SuratKargo\Data\PYProje
     */
    public function setEkapNo($EkapNo)
    {
      $this->EkapNo = $EkapNo;
      return $this;
    }

    /**
     * @return MLYPersonelFaaliyetPointer
     */
    public function getSorumluKullanici()
    {
      return $this->SorumluKullanici;
    }

    /**
     * @param MLYPersonelFaaliyetPointer $SorumluKullanici
     * @return \FurkanMeclis\SuratKargo\Data\PYProje
     */
    public function setSorumluKullanici($SorumluKullanici)
    {
      $this->SorumluKullanici = $SorumluKullanici;
      return $this;
    }

    /**
     * @return CariHesabiPointer
     */
    public function getProjeCari()
    {
      return $this->ProjeCari;
    }

    /**
     * @param CariHesabiPointer $ProjeCari
     * @return \FurkanMeclis\SuratKargo\Data\PYProje
     */
    public function setProjeCari($ProjeCari)
    {
      $this->ProjeCari = $ProjeCari;
      return $this;
    }

    /**
     * @return \DateTime
     */
    public function getSozlesmeTarihi()
    {
      if ($this->SozlesmeTarihi == null) {
        return null;
      } else {
        try {
          return new \DateTime($this->SozlesmeTarihi);
        } catch (\Exception $e) {
          return false;
        }
      }
    }

    /**
     * @param \DateTime $SozlesmeTarihi
     * @return \FurkanMeclis\SuratKargo\Data\PYProje
     */
    public function setSozlesmeTarihi(\DateTime $SozlesmeTarihi)
    {
      $this->SozlesmeTarihi = $SozlesmeTarihi->format(\DateTime::ATOM);
      return $this;
    }

    /**
     * @return \DateTime
     */
    public function getBaslamaTarihi()
    {
      if ($this->BaslamaTarihi == null) {
        return null;
      } else {
        try {
          return new \DateTime($this->BaslamaTarihi);
        } catch (\Exception $e) {
          return false;
        }
      }
    }

    /**
     * @param \DateTime $BaslamaTarihi
     * @return \FurkanMeclis\SuratKargo\Data\PYProje
     */
    public function setBaslamaTarihi(\DateTime $BaslamaTarihi)
    {
      $this->BaslamaTarihi = $BaslamaTarihi->format(\DateTime::ATOM);
      return $this;
    }

    /**
     * @return \DateTime
     */
    public function getBitirmeTarihi()
    {
      if ($this->BitirmeTarihi == null) {
        return null;
      } else {
        try {
          return new \DateTime($this->BitirmeTarihi);
        } catch (\Exception $e) {
          return false;
        }
      }
    }

    /**
     * @param \DateTime $BitirmeTarihi
     * @return \FurkanMeclis\SuratKargo\Data\PYProje
     */
    public function setBitirmeTarihi(\DateTime $BitirmeTarihi)
    {
      $this->BitirmeTarihi = $BitirmeTarihi->format(\DateTime::ATOM);
      return $this;
    }

    /**
     * @return \DateTime
     */
    public function getIhaleTarihi()
    {
      if ($this->IhaleTarihi == null) {
        return null;
      } else {
        try {
          return new \DateTime($this->IhaleTarihi);
        } catch (\Exception $e) {
          return false;
        }
      }
    }

    /**
     * @param \DateTime $IhaleTarihi
     * @return \FurkanMeclis\SuratKargo\Data\PYProje
     */
    public function setIhaleTarihi(\DateTime $IhaleTarihi)
    {
      $this->IhaleTarihi = $IhaleTarihi->format(\DateTime::ATOM);
      return $this;
    }

    /**
     * @return \DateTime
     */
    public function getTahKurulumTarihi()
    {
      if ($this->TahKurulumTarihi == null) {
        return null;
      } else {
        try {
          return new \DateTime($this->TahKurulumTarihi);
        } catch (\Exception $e) {
          return false;
        }
      }
    }

    /**
     * @param \DateTime $TahKurulumTarihi
     * @return \FurkanMeclis\SuratKargo\Data\PYProje
     */
    public function setTahKurulumTarihi(\DateTime $TahKurulumTarihi)
    {
      $this->TahKurulumTarihi = $TahKurulumTarihi->format(\DateTime::ATOM);
      return $this;
    }

    /**
     * @return \DateTime
     */
    public function getGercKurulumTarihi()
    {
      if ($this->GercKurulumTarihi == null) {
        return null;
      } else {
        try {
          return new \DateTime($this->GercKurulumTarihi);
        } catch (\Exception $e) {
          return false;
        }
      }
    }

    /**
     * @param \DateTime $GercKurulumTarihi
     * @return \FurkanMeclis\SuratKargo\Data\PYProje
     */
    public function setGercKurulumTarihi(\DateTime $GercKurulumTarihi)
    {
      $this->GercKurulumTarihi = $GercKurulumTarihi->format(\DateTime::ATOM);
      return $this;
    }

    /**
     * @return \DateTime
     */
    public function getTahTeslimTarihi()
    {
      if ($this->TahTeslimTarihi == null) {
        return null;
      } else {
        try {
          return new \DateTime($this->TahTeslimTarihi);
        } catch (\Exception $e) {
          return false;
        }
      }
    }

    /**
     * @param \DateTime $TahTeslimTarihi
     * @return \FurkanMeclis\SuratKargo\Data\PYProje
     */
    public function setTahTeslimTarihi(\DateTime $TahTeslimTarihi)
    {
      $this->TahTeslimTarihi = $TahTeslimTarihi->format(\DateTime::ATOM);
      return $this;
    }

    /**
     * @return \DateTime
     */
    public function getGercTeslimTarihi()
    {
      if ($this->GercTeslimTarihi == null) {
        return null;
      } else {
        try {
          return new \DateTime($this->GercTeslimTarihi);
        } catch (\Exception $e) {
          return false;
        }
      }
    }

    /**
     * @param \DateTime $GercTeslimTarihi
     * @return \FurkanMeclis\SuratKargo\Data\PYProje
     */
    public function setGercTeslimTarihi(\DateTime $GercTeslimTarihi)
    {
      $this->GercTeslimTarihi = $GercTeslimTarihi->format(\DateTime::ATOM);
      return $this;
    }

    /**
     * @return \DateTime
     */
    public function getTahTahsilatTarihi()
    {
      if ($this->TahTahsilatTarihi == null) {
        return null;
      } else {
        try {
          return new \DateTime($this->TahTahsilatTarihi);
        } catch (\Exception $e) {
          return false;
        }
      }
    }

    /**
     * @param \DateTime $TahTahsilatTarihi
     * @return \FurkanMeclis\SuratKargo\Data\PYProje
     */
    public function setTahTahsilatTarihi(\DateTime $TahTahsilatTarihi)
    {
      $this->TahTahsilatTarihi = $TahTahsilatTarihi->format(\DateTime::ATOM);
      return $this;
    }

    /**
     * @return \DateTime
     */
    public function getGercTahsilatTarihi()
    {
      if ($this->GercTahsilatTarihi == null) {
        return null;
      } else {
        try {
          return new \DateTime($this->GercTahsilatTarihi);
        } catch (\Exception $e) {
          return false;
        }
      }
    }

    /**
     * @param \DateTime $GercTahsilatTarihi
     * @return \FurkanMeclis\SuratKargo\Data\PYProje
     */
    public function setGercTahsilatTarihi(\DateTime $GercTahsilatTarihi)
    {
      $this->GercTahsilatTarihi = $GercTahsilatTarihi->format(\DateTime::ATOM);
      return $this;
    }

    /**
     * @return \DateTime
     */
    public function getKesinKabulTarihi()
    {
      if ($this->KesinKabulTarihi == null) {
        return null;
      } else {
        try {
          return new \DateTime($this->KesinKabulTarihi);
        } catch (\Exception $e) {
          return false;
        }
      }
    }

    /**
     * @param \DateTime $KesinKabulTarihi
     * @return \FurkanMeclis\SuratKargo\Data\PYProje
     */
    public function setKesinKabulTarihi(\DateTime $KesinKabulTarihi)
    {
      $this->KesinKabulTarihi = $KesinKabulTarihi->format(\DateTime::ATOM);
      return $this;
    }

    /**
     * @return DovizliTutar
     */
    public function getSatisBedeli()
    {
      return $this->SatisBedeli;
    }

    /**
     * @param DovizliTutar $SatisBedeli
     * @return \FurkanMeclis\SuratKargo\Data\PYProje
     */
    public function setSatisBedeli($SatisBedeli)
    {
      $this->SatisBedeli = $SatisBedeli;
      return $this;
    }

    /**
     * @return DovizliTutar
     */
    public function getMaliyetBedeli()
    {
      return $this->MaliyetBedeli;
    }

    /**
     * @param DovizliTutar $MaliyetBedeli
     * @return \FurkanMeclis\SuratKargo\Data\PYProje
     */
    public function setMaliyetBedeli($MaliyetBedeli)
    {
      $this->MaliyetBedeli = $MaliyetBedeli;
      return $this;
    }

    /**
     * @return float
     */
    public function getKarlilikOrani()
    {
      return $this->KarlilikOrani;
    }

    /**
     * @param float $KarlilikOrani
     * @return \FurkanMeclis\SuratKargo\Data\PYProje
     */
    public function setKarlilikOrani($KarlilikOrani)
    {
      $this->KarlilikOrani = $KarlilikOrani;
      return $this;
    }

    /**
     * @return int
     */
    public function getKisiSayisi()
    {
      return $this->KisiSayisi;
    }

    /**
     * @param int $KisiSayisi
     * @return \FurkanMeclis\SuratKargo\Data\PYProje
     */
    public function setKisiSayisi($KisiSayisi)
    {
      $this->KisiSayisi = $KisiSayisi;
      return $this;
    }

    /**
     * @return string
     */
    public function getIptalNedeni()
    {
      return $this->IptalNedeni;
    }

    /**
     * @param string $IptalNedeni
     * @return \FurkanMeclis\SuratKargo\Data\PYProje
     */
    public function setIptalNedeni($IptalNedeni)
    {
      $this->IptalNedeni = $IptalNedeni;
      return $this;
    }

    /**
     * @return DovizliTutar
     */
    public function getTahminiDestekBedeli()
    {
      return $this->TahminiDestekBedeli;
    }

    /**
     * @param DovizliTutar $TahminiDestekBedeli
     * @return \FurkanMeclis\SuratKargo\Data\PYProje
     */
    public function setTahminiDestekBedeli($TahminiDestekBedeli)
    {
      $this->TahminiDestekBedeli = $TahminiDestekBedeli;
      return $this;
    }

    /**
     * @return DovizliTutar
     */
    public function getTahminiKurulumBedeli()
    {
      return $this->TahminiKurulumBedeli;
    }

    /**
     * @param DovizliTutar $TahminiKurulumBedeli
     * @return \FurkanMeclis\SuratKargo\Data\PYProje
     */
    public function setTahminiKurulumBedeli($TahminiKurulumBedeli)
    {
      $this->TahminiKurulumBedeli = $TahminiKurulumBedeli;
      return $this;
    }

    /**
     * @return float
     */
    public function getKikOrani()
    {
      return $this->KikOrani;
    }

    /**
     * @param float $KikOrani
     * @return \FurkanMeclis\SuratKargo\Data\PYProje
     */
    public function setKikOrani($KikOrani)
    {
      $this->KikOrani = $KikOrani;
      return $this;
    }

    /**
     * @return float
     */
    public function getDamgaVergisiOrani()
    {
      return $this->DamgaVergisiOrani;
    }

    /**
     * @param float $DamgaVergisiOrani
     * @return \FurkanMeclis\SuratKargo\Data\PYProje
     */
    public function setDamgaVergisiOrani($DamgaVergisiOrani)
    {
      $this->DamgaVergisiOrani = $DamgaVergisiOrani;
      return $this;
    }

    /**
     * @return float
     */
    public function getKararPuluOrani()
    {
      return $this->KararPuluOrani;
    }

    /**
     * @param float $KararPuluOrani
     * @return \FurkanMeclis\SuratKargo\Data\PYProje
     */
    public function setKararPuluOrani($KararPuluOrani)
    {
      $this->KararPuluOrani = $KararPuluOrani;
      return $this;
    }

}
