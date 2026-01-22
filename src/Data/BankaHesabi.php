<?php

namespace FurkanMeclis\SuratKargo\Data;

class BankaHesabi extends Hesap
{

    /**
     * @var BankaHesabiTuru $HesapTuru
     */
    protected $HesapTuru = null;

    /**
     * @var DovizTuruPointer $HesapDovizi
     */
    protected $HesapDovizi = null;

    /**
     * @var string $HesapNo
     */
    protected $HesapNo = null;

    /**
     * @var BankaSubesiPointer $Subesi
     */
    protected $Subesi = null;

    /**
     * @var ArrayOfBankaHesabiBakiye $Bakiyeler
     */
    protected $Bakiyeler = null;

    /**
     * @var float $CalismaKomisyonu
     */
    protected $CalismaKomisyonu = null;

    /**
     * @var float $HediyePuanKomisyonu
     */
    protected $HediyePuanKomisyonu = null;

    /**
     * @var int $PosTahsilatVade
     */
    protected $PosTahsilatVade = null;

    /**
     * @var string $IBAN
     */
    protected $IBAN = null;

    /**
     * @var string $EntegrasyonKodu
     */
    protected $EntegrasyonKodu = null;

    /**
     * @var string $EntegrasyonSifre
     */
    protected $EntegrasyonSifre = null;

    /**
     * @var string $WebServisAdresi
     */
    protected $WebServisAdresi = null;

    /**
     * @var string $FtpServisAdresi
     */
    protected $FtpServisAdresi = null;

    /**
     * @var BankaHesabiMuhasebeHesapSablonuPointer $MuhasebeHesapSablonu
     */
    protected $MuhasebeHesapSablonu = null;

    /**
     * @var \DateTime $OnayTarihi
     */
    protected $OnayTarihi = null;

    /**
     * @var boolean $SadecePozitif
     */
    protected $SadecePozitif = null;

    /**
     * @param EntityReadState $ReadState
     * @param int $ObjId
     * @param boolean $Aktif
     * @param int $IsOther
     * @param boolean $usedObjIdForInsert
     * @param OncekiAylaraKayitGirisSiniriValidasyonAsamalari $ValidasyonAsamasi
     * @param boolean $KayitGirisSiniriKontroluUygula
     * @param BankaHesabiTuru $HesapTuru
     * @param float $CalismaKomisyonu
     * @param float $HediyePuanKomisyonu
     * @param int $PosTahsilatVade
     * @param \DateTime $OnayTarihi
     * @param boolean $SadecePozitif
     */
    public function __construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula, $HesapTuru, $CalismaKomisyonu, $HediyePuanKomisyonu, $PosTahsilatVade, \DateTime $OnayTarihi, $SadecePozitif)
    {
      parent::__construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula);
      $this->HesapTuru = $HesapTuru;
      $this->CalismaKomisyonu = $CalismaKomisyonu;
      $this->HediyePuanKomisyonu = $HediyePuanKomisyonu;
      $this->PosTahsilatVade = $PosTahsilatVade;
      $this->OnayTarihi = $OnayTarihi->format(\DateTime::ATOM);
      $this->SadecePozitif = $SadecePozitif;
    }

    /**
     * @return BankaHesabiTuru
     */
    public function getHesapTuru()
    {
      return $this->HesapTuru;
    }

    /**
     * @param BankaHesabiTuru $HesapTuru
     * @return \FurkanMeclis\SuratKargo\Data\BankaHesabi
     */
    public function setHesapTuru($HesapTuru)
    {
      $this->HesapTuru = $HesapTuru;
      return $this;
    }

    /**
     * @return DovizTuruPointer
     */
    public function getHesapDovizi()
    {
      return $this->HesapDovizi;
    }

    /**
     * @param DovizTuruPointer $HesapDovizi
     * @return \FurkanMeclis\SuratKargo\Data\BankaHesabi
     */
    public function setHesapDovizi($HesapDovizi)
    {
      $this->HesapDovizi = $HesapDovizi;
      return $this;
    }

    /**
     * @return string
     */
    public function getHesapNo()
    {
      return $this->HesapNo;
    }

    /**
     * @param string $HesapNo
     * @return \FurkanMeclis\SuratKargo\Data\BankaHesabi
     */
    public function setHesapNo($HesapNo)
    {
      $this->HesapNo = $HesapNo;
      return $this;
    }

    /**
     * @return BankaSubesiPointer
     */
    public function getSubesi()
    {
      return $this->Subesi;
    }

    /**
     * @param BankaSubesiPointer $Subesi
     * @return \FurkanMeclis\SuratKargo\Data\BankaHesabi
     */
    public function setSubesi($Subesi)
    {
      $this->Subesi = $Subesi;
      return $this;
    }

    /**
     * @return ArrayOfBankaHesabiBakiye
     */
    public function getBakiyeler()
    {
      return $this->Bakiyeler;
    }

    /**
     * @param ArrayOfBankaHesabiBakiye $Bakiyeler
     * @return \FurkanMeclis\SuratKargo\Data\BankaHesabi
     */
    public function setBakiyeler($Bakiyeler)
    {
      $this->Bakiyeler = $Bakiyeler;
      return $this;
    }

    /**
     * @return float
     */
    public function getCalismaKomisyonu()
    {
      return $this->CalismaKomisyonu;
    }

    /**
     * @param float $CalismaKomisyonu
     * @return \FurkanMeclis\SuratKargo\Data\BankaHesabi
     */
    public function setCalismaKomisyonu($CalismaKomisyonu)
    {
      $this->CalismaKomisyonu = $CalismaKomisyonu;
      return $this;
    }

    /**
     * @return float
     */
    public function getHediyePuanKomisyonu()
    {
      return $this->HediyePuanKomisyonu;
    }

    /**
     * @param float $HediyePuanKomisyonu
     * @return \FurkanMeclis\SuratKargo\Data\BankaHesabi
     */
    public function setHediyePuanKomisyonu($HediyePuanKomisyonu)
    {
      $this->HediyePuanKomisyonu = $HediyePuanKomisyonu;
      return $this;
    }

    /**
     * @return int
     */
    public function getPosTahsilatVade()
    {
      return $this->PosTahsilatVade;
    }

    /**
     * @param int $PosTahsilatVade
     * @return \FurkanMeclis\SuratKargo\Data\BankaHesabi
     */
    public function setPosTahsilatVade($PosTahsilatVade)
    {
      $this->PosTahsilatVade = $PosTahsilatVade;
      return $this;
    }

    /**
     * @return string
     */
    public function getIBAN()
    {
      return $this->IBAN;
    }

    /**
     * @param string $IBAN
     * @return \FurkanMeclis\SuratKargo\Data\BankaHesabi
     */
    public function setIBAN($IBAN)
    {
      $this->IBAN = $IBAN;
      return $this;
    }

    /**
     * @return string
     */
    public function getEntegrasyonKodu()
    {
      return $this->EntegrasyonKodu;
    }

    /**
     * @param string $EntegrasyonKodu
     * @return \FurkanMeclis\SuratKargo\Data\BankaHesabi
     */
    public function setEntegrasyonKodu($EntegrasyonKodu)
    {
      $this->EntegrasyonKodu = $EntegrasyonKodu;
      return $this;
    }

    /**
     * @return string
     */
    public function getEntegrasyonSifre()
    {
      return $this->EntegrasyonSifre;
    }

    /**
     * @param string $EntegrasyonSifre
     * @return \FurkanMeclis\SuratKargo\Data\BankaHesabi
     */
    public function setEntegrasyonSifre($EntegrasyonSifre)
    {
      $this->EntegrasyonSifre = $EntegrasyonSifre;
      return $this;
    }

    /**
     * @return string
     */
    public function getWebServisAdresi()
    {
      return $this->WebServisAdresi;
    }

    /**
     * @param string $WebServisAdresi
     * @return \FurkanMeclis\SuratKargo\Data\BankaHesabi
     */
    public function setWebServisAdresi($WebServisAdresi)
    {
      $this->WebServisAdresi = $WebServisAdresi;
      return $this;
    }

    /**
     * @return string
     */
    public function getFtpServisAdresi()
    {
      return $this->FtpServisAdresi;
    }

    /**
     * @param string $FtpServisAdresi
     * @return \FurkanMeclis\SuratKargo\Data\BankaHesabi
     */
    public function setFtpServisAdresi($FtpServisAdresi)
    {
      $this->FtpServisAdresi = $FtpServisAdresi;
      return $this;
    }

    /**
     * @return BankaHesabiMuhasebeHesapSablonuPointer
     */
    public function getMuhasebeHesapSablonu()
    {
      return $this->MuhasebeHesapSablonu;
    }

    /**
     * @param BankaHesabiMuhasebeHesapSablonuPointer $MuhasebeHesapSablonu
     * @return \FurkanMeclis\SuratKargo\Data\BankaHesabi
     */
    public function setMuhasebeHesapSablonu($MuhasebeHesapSablonu)
    {
      $this->MuhasebeHesapSablonu = $MuhasebeHesapSablonu;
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
     * @return \FurkanMeclis\SuratKargo\Data\BankaHesabi
     */
    public function setOnayTarihi(\DateTime $OnayTarihi)
    {
      $this->OnayTarihi = $OnayTarihi->format(\DateTime::ATOM);
      return $this;
    }

    /**
     * @return boolean
     */
    public function getSadecePozitif()
    {
      return $this->SadecePozitif;
    }

    /**
     * @param boolean $SadecePozitif
     * @return \FurkanMeclis\SuratKargo\Data\BankaHesabi
     */
    public function setSadecePozitif($SadecePozitif)
    {
      $this->SadecePozitif = $SadecePozitif;
      return $this;
    }

}
