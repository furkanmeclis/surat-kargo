<?php

namespace FurkanMeclis\SuratKargo\Data;

class KDonem extends Entity
{

    /**
     * @var string $Ad
     */
    protected $Ad = null;

    /**
     * @var \DateTime $BasTarih1
     */
    protected $BasTarih1 = null;

    /**
     * @var \DateTime $BitTarih1
     */
    protected $BitTarih1 = null;

    /**
     * @var \DateTime $BasTarih2
     */
    protected $BasTarih2 = null;

    /**
     * @var \DateTime $BitTarih2
     */
    protected $BitTarih2 = null;

    /**
     * @var string $Grup
     */
    protected $Grup = null;

    /**
     * @param EntityReadState $ReadState
     * @param int $ObjId
     * @param boolean $Aktif
     * @param int $IsOther
     * @param boolean $usedObjIdForInsert
     * @param OncekiAylaraKayitGirisSiniriValidasyonAsamalari $ValidasyonAsamasi
     * @param boolean $KayitGirisSiniriKontroluUygula
     * @param \DateTime $BasTarih1
     * @param \DateTime $BitTarih1
     * @param \DateTime $BasTarih2
     * @param \DateTime $BitTarih2
     */
    public function __construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula, \DateTime $BasTarih1, \DateTime $BitTarih1, \DateTime $BasTarih2, \DateTime $BitTarih2)
    {
      parent::__construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula);
      $this->BasTarih1 = $BasTarih1->format(\DateTime::ATOM);
      $this->BitTarih1 = $BitTarih1->format(\DateTime::ATOM);
      $this->BasTarih2 = $BasTarih2->format(\DateTime::ATOM);
      $this->BitTarih2 = $BitTarih2->format(\DateTime::ATOM);
    }

    /**
     * @return string
     */
    public function getAd()
    {
      return $this->Ad;
    }

    /**
     * @param string $Ad
     * @return \FurkanMeclis\SuratKargo\Data\KDonem
     */
    public function setAd($Ad)
    {
      $this->Ad = $Ad;
      return $this;
    }

    /**
     * @return \DateTime
     */
    public function getBasTarih1()
    {
      if ($this->BasTarih1 == null) {
        return null;
      } else {
        try {
          return new \DateTime($this->BasTarih1);
        } catch (\Exception $e) {
          return false;
        }
      }
    }

    /**
     * @param \DateTime $BasTarih1
     * @return \FurkanMeclis\SuratKargo\Data\KDonem
     */
    public function setBasTarih1(\DateTime $BasTarih1)
    {
      $this->BasTarih1 = $BasTarih1->format(\DateTime::ATOM);
      return $this;
    }

    /**
     * @return \DateTime
     */
    public function getBitTarih1()
    {
      if ($this->BitTarih1 == null) {
        return null;
      } else {
        try {
          return new \DateTime($this->BitTarih1);
        } catch (\Exception $e) {
          return false;
        }
      }
    }

    /**
     * @param \DateTime $BitTarih1
     * @return \FurkanMeclis\SuratKargo\Data\KDonem
     */
    public function setBitTarih1(\DateTime $BitTarih1)
    {
      $this->BitTarih1 = $BitTarih1->format(\DateTime::ATOM);
      return $this;
    }

    /**
     * @return \DateTime
     */
    public function getBasTarih2()
    {
      if ($this->BasTarih2 == null) {
        return null;
      } else {
        try {
          return new \DateTime($this->BasTarih2);
        } catch (\Exception $e) {
          return false;
        }
      }
    }

    /**
     * @param \DateTime $BasTarih2
     * @return \FurkanMeclis\SuratKargo\Data\KDonem
     */
    public function setBasTarih2(\DateTime $BasTarih2)
    {
      $this->BasTarih2 = $BasTarih2->format(\DateTime::ATOM);
      return $this;
    }

    /**
     * @return \DateTime
     */
    public function getBitTarih2()
    {
      if ($this->BitTarih2 == null) {
        return null;
      } else {
        try {
          return new \DateTime($this->BitTarih2);
        } catch (\Exception $e) {
          return false;
        }
      }
    }

    /**
     * @param \DateTime $BitTarih2
     * @return \FurkanMeclis\SuratKargo\Data\KDonem
     */
    public function setBitTarih2(\DateTime $BitTarih2)
    {
      $this->BitTarih2 = $BitTarih2->format(\DateTime::ATOM);
      return $this;
    }

    /**
     * @return string
     */
    public function getGrup()
    {
      return $this->Grup;
    }

    /**
     * @param string $Grup
     * @return \FurkanMeclis\SuratKargo\Data\KDonem
     */
    public function setGrup($Grup)
    {
      $this->Grup = $Grup;
      return $this;
    }

}
