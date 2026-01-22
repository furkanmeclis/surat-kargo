<?php

namespace FurkanMeclis\SuratKargo\Data;

class CariBelgesi extends Belge
{

    /**
     * @var CariHesabiPointer $ReferansCariHesabi
     */
    protected $ReferansCariHesabi = null;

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
      parent::__construct($ReadState, $ObjId, $Aktif, $IsOther, $usedObjIdForInsert, $ValidasyonAsamasi, $KayitGirisSiniriKontroluUygula, $OlusturulmaTarihi, $GuncellenmeTarihi);
    }

    /**
     * @return CariHesabiPointer
     */
    public function getReferansCariHesabi()
    {
      return $this->ReferansCariHesabi;
    }

    /**
     * @param CariHesabiPointer $ReferansCariHesabi
     * @return \FurkanMeclis\SuratKargo\Data\CariBelgesi
     */
    public function setReferansCariHesabi($ReferansCariHesabi)
    {
      $this->ReferansCariHesabi = $ReferansCariHesabi;
      return $this;
    }

}
