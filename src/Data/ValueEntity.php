<?php

namespace FurkanMeclis\SuratKargo\Data;

abstract class ValueEntity extends BaseEntity
{

    /**
     * @param EntityReadState $ReadState
     */
    public function __construct($ReadState)
    {
      parent::__construct($ReadState);
    }

}
