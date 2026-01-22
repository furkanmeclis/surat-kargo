<?php

namespace FurkanMeclis\SuratKargo\Data;

class KEvrakIptal extends Entity
{

    /**
     * @var \DateTime $Tarih
     */
    protected $Tarih = null;

    /**
     * @var string $Aciklama
     */
    protected $Aciklama = null;

    /**
     * @var KEvrakIptalSebebi $IptalSebebi
     */
    protected $IptalSebebi = null;

    /**
     * @var string $IptaliOnaylayan
     */
    protected $IptaliOnaylayan = null;

    /**
     * @var SubeSeriZimmetPointer $IptalEdilenEvrakSeri
     */
    protected $IptalEdilenEvrakSeri = null;

    /**
     * @var float $IptalEdilenEvrakSiraNo
     */
    protected $IptalEdilenEvrakSiraNo = null;

    /**
     * @var string $YerineKesilenSeri
     */
    protected $YerineKesilenSeri = null;

    /**
     * @var float $YerineKesilenSiraNo
     */
    protected $YerineKesilenSiraNo = null;

    /**
     * @var KevrakIptalTuru $IptalTuru
     */
    protected $IptalTuru = null;

    /**
     * @var int $KarsiEvrakObjId
     */
    protected $KarsiEvrakObjId = null;

    /**
     * @var FATTES $IptalEdilenEvrakTuru
     */
    protected $IptalEdilenEvrakTuru = null;

    /**
     * @var FATTES $UzerineYazilanEvrakTuru
     */
    protected $UzerineYazilanEvrakTuru = null;

    /**
     * @var KIptalDurumu $IptalDurumu
     */
    protected $IptalDurumu = null;

    /**
     * @var boolean $TahsilEt
     */
    protected $TahsilEt = null;

    /**
     * @var KSubePointer $GonderenSube
     */
    protected $GonderenSube = null;

    /**
     * @var boolean $IsMusteriEntegrasyon
     */
    protected $IsMusteriEntegrasyon = null;

    /**
     * @var boolean $OtomatikEvrakIptal
     */
    protected $OtomatikEvrakIptal = null;

    /**
     * @param EntityReadState $ReadState
     * @param int $ObjId
     * @param boolean $Aktif
     * @param int $IsOther
     * @param boolean $usedObjIdForInsert
     * @param OncekiAylaraKayitGirisSiniriValidasyonAsamalari $ValidasyonAsamasi
     * @param boolean $KayitGirisSiniriKontroluUygula
     * @param \DateTime $Tarih
     * @param KEvrakIptalSebebi $IptalSebebi
     * @param float $IptalEdilenEvrakSiraNo
     * @param float $YerineKesilenSiraNo
     * @param KevrakIptalTuru $IptalTuru
     * @param int $KarsiEvrakObjId
     * @param FATTES $IptalEdilenEvrakTuru
     * @param FATTES $UzerineYazilanEvrakTuru
     * @param KIptalDurumu $IptalDurumu
     * @param boolean $TahsilEt
     * @param boolean $IsMusteriEntegrasyon
     * @param boolean $OtomatikEvrakIptal
     */
    public function __construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula, \DateTime $Tarih, $IptalSebebi, $IptalEdilenEvrakSiraNo, $YerineKesilenSiraNo, $IptalTuru, $KarsiEvrakObjId, $IptalEdilenEvrakTuru, $UzerineYazilanEvrakTuru, $IptalDurumu, $TahsilEt, $IsMusteriEntegrasyon, $OtomatikEvrakIptal)
    {
      parent::__construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula);
      $this->Tarih = $Tarih->format(\DateTime::ATOM);
      $this->IptalSebebi = $IptalSebebi;
      $this->IptalEdilenEvrakSiraNo = $IptalEdilenEvrakSiraNo;
      $this->YerineKesilenSiraNo = $YerineKesilenSiraNo;
      $this->IptalTuru = $IptalTuru;
      $this->KarsiEvrakObjId = $KarsiEvrakObjId;
      $this->IptalEdilenEvrakTuru = $IptalEdilenEvrakTuru;
      $this->UzerineYazilanEvrakTuru = $UzerineYazilanEvrakTuru;
      $this->IptalDurumu = $IptalDurumu;
      $this->TahsilEt = $TahsilEt;
      $this->IsMusteriEntegrasyon = $IsMusteriEntegrasyon;
      $this->OtomatikEvrakIptal = $OtomatikEvrakIptal;
    }

    /**
     * @return \DateTime
     */
    public function getTarih()
    {
      if ($this->Tarih == null) {
        return null;
      } else {
        try {
          return new \DateTime($this->Tarih);
        } catch (\Exception $e) {
          return false;
        }
      }
    }

    /**
     * @param \DateTime $Tarih
     * @return \FurkanMeclis\SuratKargo\Data\KEvrakIptal
     */
    public function setTarih(\DateTime $Tarih)
    {
      $this->Tarih = $Tarih->format(\DateTime::ATOM);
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
     * @return \FurkanMeclis\SuratKargo\Data\KEvrakIptal
     */
    public function setAciklama($Aciklama)
    {
      $this->Aciklama = $Aciklama;
      return $this;
    }

    /**
     * @return KEvrakIptalSebebi
     */
    public function getIptalSebebi()
    {
      return $this->IptalSebebi;
    }

    /**
     * @param KEvrakIptalSebebi $IptalSebebi
     * @return \FurkanMeclis\SuratKargo\Data\KEvrakIptal
     */
    public function setIptalSebebi($IptalSebebi)
    {
      $this->IptalSebebi = $IptalSebebi;
      return $this;
    }

    /**
     * @return string
     */
    public function getIptaliOnaylayan()
    {
      return $this->IptaliOnaylayan;
    }

    /**
     * @param string $IptaliOnaylayan
     * @return \FurkanMeclis\SuratKargo\Data\KEvrakIptal
     */
    public function setIptaliOnaylayan($IptaliOnaylayan)
    {
      $this->IptaliOnaylayan = $IptaliOnaylayan;
      return $this;
    }

    /**
     * @return SubeSeriZimmetPointer
     */
    public function getIptalEdilenEvrakSeri()
    {
      return $this->IptalEdilenEvrakSeri;
    }

    /**
     * @param SubeSeriZimmetPointer $IptalEdilenEvrakSeri
     * @return \FurkanMeclis\SuratKargo\Data\KEvrakIptal
     */
    public function setIptalEdilenEvrakSeri($IptalEdilenEvrakSeri)
    {
      $this->IptalEdilenEvrakSeri = $IptalEdilenEvrakSeri;
      return $this;
    }

    /**
     * @return float
     */
    public function getIptalEdilenEvrakSiraNo()
    {
      return $this->IptalEdilenEvrakSiraNo;
    }

    /**
     * @param float $IptalEdilenEvrakSiraNo
     * @return \FurkanMeclis\SuratKargo\Data\KEvrakIptal
     */
    public function setIptalEdilenEvrakSiraNo($IptalEdilenEvrakSiraNo)
    {
      $this->IptalEdilenEvrakSiraNo = $IptalEdilenEvrakSiraNo;
      return $this;
    }

    /**
     * @return string
     */
    public function getYerineKesilenSeri()
    {
      return $this->YerineKesilenSeri;
    }

    /**
     * @param string $YerineKesilenSeri
     * @return \FurkanMeclis\SuratKargo\Data\KEvrakIptal
     */
    public function setYerineKesilenSeri($YerineKesilenSeri)
    {
      $this->YerineKesilenSeri = $YerineKesilenSeri;
      return $this;
    }

    /**
     * @return float
     */
    public function getYerineKesilenSiraNo()
    {
      return $this->YerineKesilenSiraNo;
    }

    /**
     * @param float $YerineKesilenSiraNo
     * @return \FurkanMeclis\SuratKargo\Data\KEvrakIptal
     */
    public function setYerineKesilenSiraNo($YerineKesilenSiraNo)
    {
      $this->YerineKesilenSiraNo = $YerineKesilenSiraNo;
      return $this;
    }

    /**
     * @return KevrakIptalTuru
     */
    public function getIptalTuru()
    {
      return $this->IptalTuru;
    }

    /**
     * @param KevrakIptalTuru $IptalTuru
     * @return \FurkanMeclis\SuratKargo\Data\KEvrakIptal
     */
    public function setIptalTuru($IptalTuru)
    {
      $this->IptalTuru = $IptalTuru;
      return $this;
    }

    /**
     * @return int
     */
    public function getKarsiEvrakObjId()
    {
      return $this->KarsiEvrakObjId;
    }

    /**
     * @param int $KarsiEvrakObjId
     * @return \FurkanMeclis\SuratKargo\Data\KEvrakIptal
     */
    public function setKarsiEvrakObjId($KarsiEvrakObjId)
    {
      $this->KarsiEvrakObjId = $KarsiEvrakObjId;
      return $this;
    }

    /**
     * @return FATTES
     */
    public function getIptalEdilenEvrakTuru()
    {
      return $this->IptalEdilenEvrakTuru;
    }

    /**
     * @param FATTES $IptalEdilenEvrakTuru
     * @return \FurkanMeclis\SuratKargo\Data\KEvrakIptal
     */
    public function setIptalEdilenEvrakTuru($IptalEdilenEvrakTuru)
    {
      $this->IptalEdilenEvrakTuru = $IptalEdilenEvrakTuru;
      return $this;
    }

    /**
     * @return FATTES
     */
    public function getUzerineYazilanEvrakTuru()
    {
      return $this->UzerineYazilanEvrakTuru;
    }

    /**
     * @param FATTES $UzerineYazilanEvrakTuru
     * @return \FurkanMeclis\SuratKargo\Data\KEvrakIptal
     */
    public function setUzerineYazilanEvrakTuru($UzerineYazilanEvrakTuru)
    {
      $this->UzerineYazilanEvrakTuru = $UzerineYazilanEvrakTuru;
      return $this;
    }

    /**
     * @return KIptalDurumu
     */
    public function getIptalDurumu()
    {
      return $this->IptalDurumu;
    }

    /**
     * @param KIptalDurumu $IptalDurumu
     * @return \FurkanMeclis\SuratKargo\Data\KEvrakIptal
     */
    public function setIptalDurumu($IptalDurumu)
    {
      $this->IptalDurumu = $IptalDurumu;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getTahsilEt()
    {
      return $this->TahsilEt;
    }

    /**
     * @param boolean $TahsilEt
     * @return \FurkanMeclis\SuratKargo\Data\KEvrakIptal
     */
    public function setTahsilEt($TahsilEt)
    {
      $this->TahsilEt = $TahsilEt;
      return $this;
    }

    /**
     * @return KSubePointer
     */
    public function getGonderenSube()
    {
      return $this->GonderenSube;
    }

    /**
     * @param KSubePointer $GonderenSube
     * @return \FurkanMeclis\SuratKargo\Data\KEvrakIptal
     */
    public function setGonderenSube($GonderenSube)
    {
      $this->GonderenSube = $GonderenSube;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getIsMusteriEntegrasyon()
    {
      return $this->IsMusteriEntegrasyon;
    }

    /**
     * @param boolean $IsMusteriEntegrasyon
     * @return \FurkanMeclis\SuratKargo\Data\KEvrakIptal
     */
    public function setIsMusteriEntegrasyon($IsMusteriEntegrasyon)
    {
      $this->IsMusteriEntegrasyon = $IsMusteriEntegrasyon;
      return $this;
    }

    /**
     * @return boolean
     */
    public function getOtomatikEvrakIptal()
    {
      return $this->OtomatikEvrakIptal;
    }

    /**
     * @param boolean $OtomatikEvrakIptal
     * @return \FurkanMeclis\SuratKargo\Data\KEvrakIptal
     */
    public function setOtomatikEvrakIptal($OtomatikEvrakIptal)
    {
      $this->OtomatikEvrakIptal = $OtomatikEvrakIptal;
      return $this;
    }

}
