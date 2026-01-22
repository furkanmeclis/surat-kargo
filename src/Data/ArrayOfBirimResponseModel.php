<?php

namespace FurkanMeclis\SuratKargo\Data;

class ArrayOfBirimResponseModel implements \ArrayAccess, \Iterator, \Countable
{

    /**
     * @var BirimResponseModel[] $BirimResponseModel
     */
    protected $BirimResponseModel = null;

    
    public function __construct()
    {
    
    }

    /**
     * @return BirimResponseModel[]
     */
    public function getBirimResponseModel()
    {
      return $this->BirimResponseModel;
    }

    /**
     * @param BirimResponseModel[] $BirimResponseModel
     * @return \FurkanMeclis\SuratKargo\Data\ArrayOfBirimResponseModel
     */
    public function setBirimResponseModel(array $BirimResponseModel = null)
    {
      $this->BirimResponseModel = $BirimResponseModel;
      return $this;
    }

    /**
     * ArrayAccess implementation
     *
     * @param mixed $offset An offset to check for
     * @return boolean true on success or false on failure
     */
    public function offsetExists($offset)
    {
      return isset($this->BirimResponseModel[$offset]);
    }

    /**
     * ArrayAccess implementation
     *
     * @param mixed $offset The offset to retrieve
     * @return BirimResponseModel
     */
    public function offsetGet($offset)
    {
      return $this->BirimResponseModel[$offset];
    }

    /**
     * ArrayAccess implementation
     *
     * @param mixed $offset The offset to assign the value to
     * @param BirimResponseModel $value The value to set
     * @return void
     */
    public function offsetSet($offset, $value)
    {
      if (!isset($offset)) {
        $this->BirimResponseModel[] = $value;
      } else {
        $this->BirimResponseModel[$offset] = $value;
      }
    }

    /**
     * ArrayAccess implementation
     *
     * @param mixed $offset The offset to unset
     * @return void
     */
    public function offsetUnset($offset)
    {
      unset($this->BirimResponseModel[$offset]);
    }

    /**
     * Iterator implementation
     *
     * @return BirimResponseModel Return the current element
     */
    public function current()
    {
      return current($this->BirimResponseModel);
    }

    /**
     * Iterator implementation
     * Move forward to next element
     *
     * @return void
     */
    public function next()
    {
      next($this->BirimResponseModel);
    }

    /**
     * Iterator implementation
     *
     * @return string|null Return the key of the current element or null
     */
    public function key()
    {
      return key($this->BirimResponseModel);
    }

    /**
     * Iterator implementation
     *
     * @return boolean Return the validity of the current position
     */
    public function valid()
    {
      return $this->key() !== null;
    }

    /**
     * Iterator implementation
     * Rewind the Iterator to the first element
     *
     * @return void
     */
    public function rewind()
    {
      reset($this->BirimResponseModel);
    }

    /**
     * Countable implementation
     *
     * @return BirimResponseModel Return count of elements
     */
    public function count()
    {
      return count($this->BirimResponseModel);
    }

}
