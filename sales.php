<?php
include "db.php"; 
include "layout.php";

$message = "";

/* =========================
   HANDLE CART CHECKOUT
========================= */
if(isset($_POST['submit'])){

    $cart = json_decode($_POST['cartData'], true);

    if(!$cart || count($cart) == 0){
        $message = "❌ Cart is empty";
    } else {

        foreach($cart as $item){

            $shoe_id = $item['id'];
            $qty = $item['qty'];

            $shoe = $conn->query("SELECT * FROM shoes WHERE id='$shoe_id'")->fetch_assoc();

            if($shoe && $qty <= $shoe['stock']){

                $total = $shoe['price'] * $qty;

                // Insert sale
                $conn->query("
                    INSERT INTO sales (shoe_id, quantity, total)
                    VALUES ('$shoe_id','$qty','$total')
                ");

                // Update stock
                $newStock = $shoe['stock'] - $qty;

                $conn->query("
                    UPDATE shoes 
                    SET stock='$newStock'
                    WHERE id='$shoe_id'
                ");
            }
        }

        $message = "✅ Multi-item sale completed!";
    }
}

/* =========================
   GET SHOES
========================= */
$shoes = $conn->query("SELECT * FROM shoes WHERE is_deleted = 0");
?>

<div class="card">

<h2>🧾 POS Checkout System</h2>

<?php if($message) echo "<p><b>$message</b></p>"; ?>

<form method="POST">

<!-- SHOES DROPDOWN -->
<select id="shoeSelect">
    <option value="">Select Product</option>

    <?php while($row = $shoes->fetch_assoc()){ ?>
        <option
            value="<?php echo $row['id']; ?>"
            data-name="<?php echo $row['brand']." - ".$row['name']; ?>"
            data-price="<?php echo $row['price']; ?>"
            data-stock="<?php echo $row['stock']; ?>"
        >
            <?php echo $row['brand']." - ".$row['name']; ?>
        </option>
    <?php } ?>
</select>

<br><br>

<input type="number" id="qty" placeholder="Quantity">

<br><br>

<button type="button" onclick="addToCart()">
➕ Add to Cart
</button>

<!-- CART DISPLAY -->
<div class="card">
    <h3>🛒 Cart</h3>
    <div id="cartItems"></div>
</div>

<!-- HIDDEN CART DATA -->
<input type="hidden" name="cartData" id="cartData">

<br>

<button type="submit" name="submit">
Complete Sale
</button>

</form>

</div>

<!-- =========================
     CART SCRIPT
========================= -->
<script>

let cart = [];

function addToCart(){

    const select = document.getElementById("shoeSelect");
    const qty = document.getElementById("qty");

    const option = select.options[select.selectedIndex];

    if(!option.value || qty.value <= 0){
        alert("Select a shoe and quantity");
        return;
    }

    let item = {
        id: option.value,
        name: option.getAttribute("data-name"),
        price: parseFloat(option.getAttribute("data-price")),
        qty: parseInt(qty.value)
    };

    cart.push(item);

    qty.value = "";

    renderCart();
}

function renderCart(){

    let html = "";
    let total = 0;

    cart.forEach((item, index) => {

        let itemTotal = item.price * item.qty;
        total += itemTotal;

        html += `
            <div>
                ${item.name} | ${item.qty} × $${item.price} = $${itemTotal.toFixed(2)}
                <button type="button" onclick="removeItem(${index})">❌</button>
            </div>
        `;
    });

    html += `<hr><b>Total: $${total.toFixed(2)}</b>`;

    document.getElementById("cartItems").innerHTML = html;
    document.getElementById("cartData").value = JSON.stringify(cart);
}

function removeItem(index){
    cart.splice(index,1);
    renderCart();
}

</script>

<?php include "footer.php"; ?>