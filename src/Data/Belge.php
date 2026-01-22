<?php

namespace FurkanMeclis\SuratKargo\Data;

abstract class Belge extends SerendipEntity
{

    /**
     * @var string $BelgeNo
     */
    protected $BelgeNo = null;

    /**
     * @var string $Aciklama
     */
    protected $Aciklama = null;

    /**
     * @var string $BelgeYeri
     */
    protected $BelgeYeri = null;

    /**
     * @var \DateTime $OlusturulmaTarihi
     */
    protected $OlusturulmaTarihi = null;

    /**
     * @var \DateTime $GuncellenmeTarihi
     */
    protected $GuncellenmeTarihi = null;

    /**
     * @param EntityReadState $ReadState
     * @param int $ObjId
     * @param boolean $Aktif
     * @param int $IsOther
     * @param boolean $usedObjIdForInsert
     * @param OncekiAylaraKayitGirisSiniriValidasyonAsamalari $ValidasyonAsamasi
     * @param boolean $KayitGirisSiniriKontroluUygula
     * @param \DateTime $OlusturulmaTarihi
     * @param \DateTime $GuncellenmeTarihi
     */
    public function __construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula, \DateTime $OlusturulmaTarihi, \DateTime $GuncellenmeTarihi)
    {
      parent::__construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula);
      $this->OlusturulmaTarihi = $OlusturulmaTarihi->format(\DateTime::ATOM);
      $this->GuncellenmeTarihi = $GuncellenmeTarihi->format(\DateTime::ATOM);
    }

    /**
     * @return string
     */
    public function getBelgeNo()
    {
      return $this->BelgeNo;
    }

    /**
     * @param string $BelgeNo
     * @return \FurkanMeclis\SuratKargo\Data\Belge
     */
    public function setBelgeNo($BelgeNo)
    {
      $this->BelgeNo = $BelgeNo;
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
     * @return \FurkanMeclis\SuratKargo\Data\Belge
     */
    public function setAciklama($Aciklama)
    {
      $this->Aciklama = $Aciklama;
      return $this;
    }

    /**
     * @return string
     */
    public function getBelgeYeri()
    {
      return $this->BelgeYeri;
    }

    /**
     * @param string $BelgeYeri
     * @return \FurkanMeclis\SuratKargo\Data\Belge
     */
    public function setBelgeYeri($BelgeYeri)
    {
      $this->BelgeYeri = $BelgeYeri;
      return $this;
    }

    /**
     * @return \DateTime
     */
    public function getOlusturulmaTarihi()
    {
      if ($this->OlusturulmaTarihi == null) {
        return null;
      } else {
        try {
          return new \DateTime($this->OlusturulmaTarihi);
        } catch (\Exception $e) {
          return false;
        }
      }
    }

    /**
     * @param \DateTime $OlusturulmaTarihi
     * @return \FurkanMeclis\SuratKargo\Data\Belge
     */
    public function setOlusturulmaTarihi(\DateTime $OlusturulmaTarihi)
    {
      $this->OlusturulmaTarihi = $OlusturulmaTarihi->format(\DateTime::ATOM);
      return $this;
    }

    /**
     * @return \DateTime
     */
    public function getGuncellenmeTarihi()
    {
      if ($this->GuncellenmeTarihi == null) {
        return null;
      } else {
        try {
          return new \DateTime($this->GuncellenmeTarihi);
        } catch (\Exception $e) {
          return false;
        }
      }
    }

    /**
     * @param \DateTime $GuncellenmeTarihi
     * @return \FurkanMeclis\SuratKargo\Data\Belge
     */
    public function setGuncellenmeTarihi(\DateTime $GuncellenmeTarihi)
    {
      $this->GuncellenmeTarihi = $GuncellenmeTarihi->format(\DateTime::ATOM);
      return $this;
    }

}
