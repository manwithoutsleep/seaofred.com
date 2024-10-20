<?php
class SimpleList
{
    private $cr_Count; // Count of items
    private $cr_arrSimpleList = []; // Array to hold the list

    // Constructor (equivalent to Class_Initialize in VBScript)
    public function __construct()
    {
        $this->cr_Count = 0;
        $this->cr_arrSimpleList = [];
    }

    // Destructor (equivalent to Class_Terminate in VBScript)
    public function __destruct()
    {
        $this->cr_Count = null;
        $this->cr_arrSimpleList = [];
    }

    // Set the count (setter for cr_Count)
    public function setCount($incr_Count)
    {
        $this->cr_Count = $incr_Count;
    }

    // Get the count (getter for cr_Count)
    public function getCount()
    {
        return $this->cr_Count;
    }

    // Get the list (equivalent to GetList in VBScript)
    public function getList()
    {
        if (is_null($this->cr_Count) || $this->cr_Count <= 0) {
            $this->cr_Count = 0;
            $this->cr_arrSimpleList = [];
        }
        return $this->cr_arrSimpleList;
    }

    // Get a specific item by index (equivalent to GetItem in VBScript)
    public function getItem($iItemIndex)
    {
        $validItem = false;

        if (is_numeric($iItemIndex) && intval($iItemIndex) >= 0 && intval($iItemIndex) < $this->cr_Count) {
            $validItem = true;
        }

        if ($validItem) {
            return $this->cr_arrSimpleList[$iItemIndex];
        } else {
            return null;
        }
    }

    // Add a new item (equivalent to Add in VBScript)
    public function add($itemIn)
    {
        if (is_null($this->cr_Count) || $this->cr_Count < 0) {
            $this->cr_Count = 1;
        } else {
            $this->cr_Count++;
        }

        $this->cr_arrSimpleList[] = $itemIn; // Append item to the array
    }

    // Delete an item at a specific index (equivalent to Delete in VBScript)
    public function delete($iIndex)
    {
        if ($iIndex >= 0 && $iIndex < $this->cr_Count) {
            array_splice($this->cr_arrSimpleList, $iIndex, 1); // Remove the item from the array
            $this->cr_Count--; // Decrease the count
        }
    }

    // Clear the list (equivalent to Clear in VBScript)
    public function clear()
    {
        $this->cr_Count = 0;
        $this->cr_arrSimpleList = [];
    }
}

?>
