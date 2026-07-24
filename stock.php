<div class="p-3">
    <div>
        <h3>Stock In / Out</h3>
    </div>
    <div class="row p-3 d-flex justify-content-between">
        <div class="col-6  bg-body p-2  rounded-3 ">
            <form action="" class="px-2">
              
            <div class="mb-2">
                    <p>Product</p>
                    <select name="" id="" placeholder="" class="form-select my-3">
                        <option value="">-- Select Product --</option>
                    </select>
                </div>

                <div class="mb-2">
                    <p>Transaction Type</p>

                    <div class="btn-group w-100" role="group" aria-label="Basic radio toggle button group">

                        <input type="radio" class="btn-check" name="btnradio" id="StockIn" autocomplete="off">
                        <label class="btn btn-outline-success" for="StockIn">
                             <i class="fa-solid fa-circle-arrow-down"></i>Stock IN
                        </label>

                        <input type="radio" class="btn-check" name="btnradio" id="StockOut" autocomplete="off">
                        <label class="btn btn-outline-danger" for="StockOut">
                            <i class="fa-solid fa-circle-arrow-up"></i> Stock Out
                        </label>
                    </div>
                </div>


                <div class="mb-2">
                    <p>Quantity</p>
                    <input type="number" class="form-control" name="" id="">
                </div>
                <div class="mb-2">
                    <p>Note (optional)</p>
                    <input type="text" placeholder="e.g. Purchase form supplier / Sold to customer" class="form-control" name="" id="">
                </div>
                <input type="submit" value="Submit" class="btn btn-primary w-100" name="" id="">
            </form>
        </div>
        <div class="col-6 py-3  bg-body   rounded-3 stock-card">
            <h6>Quick Info</h6>
            <div class=" border-top p-2">
                <h6><i class="fa-regular fa-circle-down text-success"></i> Stock IN <span class="fs-6 text-black-50"> — jab naya stock aaye (purchase, return, etc.)</span></h6>
                <h6> <i class="fa-regular fa-circle-up text-danger"></i> Stock OUT <span class="fs-6 text-black-50">— jab stock nikle (sale, damage, etc.)</span></h6>
            </div>
        </div>
    </div>
</div>