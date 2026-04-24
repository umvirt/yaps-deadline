<?php
/**
 * @package Deadline
 */

namespace Yaps\Controllers\deadlineNamespace;

/**
 * default Controller
 */
class defaultController extends \Yaps\YapsController
{
    /**
     * default action
     */
    public function defaultAct()
    {
        // set header
        echo "<h2>Current date " . current_date() . "</h2>";
        // init table buffer
        $s = "<tr><th>ID</th><th>Owner</th><th>Date</th><th>Name</th><th>Description</th></tr>";
        // set header
        echo "<h2>Upcoming deadlines</h2>";
        // process actual dates
        foreach ($this->yaps->Deadline->dates->actualitems() as $v) {
            // add table row
            $s .= "<tr><td><a href=" . $this->yaps->config['site_path'] . "/deadline/view/$v->id>$v->id</a></td><td>$v->owner</td><td>$v->date</td><td>$v->name</td><td>$v->description</td></tr>";
        }
        //return table
        echo "<table border=1>$s</table>";
    }
    /**
     * view date action
     */
    public function viewAct()
    {
        // get dates with specific id
        $objs = $this->yaps->Deadline->dates->item(@$_REQUEST['id']);
        // process each date
        foreach ($objs as $obj) {
            //show date info
            echo 'Date: ' . $obj->date;
            echo '<br/>Name: ' . $obj->name;
            echo '<br/>Description: ' . $obj->description;
        }
    }
    /**
     * Round chart action
     */
    public function rchartAct()
    {
        ?>
<div class="container">
<canvas width="800" height="800"></canvas>
</div>
Label: <input name=label>
Value: <input name=value>

</body>
<script>
    let ctx = document.querySelector("canvas").getContext("2d");

let cameraOffset = { x: 0, y: 0 }
let cameraZoom = 1
let MAX_ZOOM = 5
let MIN_ZOOM = 0.1
let SCROLL_SENSITIVITY = 0.0005
let isDragging = false
let dragStart = { x: 0, y: 0 }
let initialPinchDistance = null
let lastZoom = cameraZoom


    var results = [
    /*
        {label: "No unread E-mail", value: 1, weight:0.6, shade: "#0f0"},
        {label: "No unread SMS", value: 1, weight:0.6, shade: "#f00"},
        {label: "Server 1 is on", value:1, shade: "#0f0"},
        {label: "Server 2 is on", value: 0, shade: "#0f0"},
        {label: "Heater is on", value: 1, shade: "#f00"},
        {label: "Lamp is on", value:1, weight:0.3, shade: "#0f0"},
        {label: "Frige is on", value: 0, shade: "#0f0"},
        {label: "Screen is on", value: 1, weight:0.1, shade: "#f00"},
        {label: "Battery is charged", value: 1, shade: "#0f0"},
        {label: "Remote server is on", vaue: 1, shade: "#0f0"}
        */
    ];

var devents=
//[
//{date: "2024-03-01", name: "March 1"}
<?php
        $res = [];
        foreach ($this->yaps->Deadline->dates->dates() as $v) {
            $res[] = ["date" => $v['date'],"count" => $v['count']];
        }
        echo json_encode($res);
        ?>
//];


var paths=[];

var now=new Date()

//String.prototype.padStart.

function pad(num, size) {
    num = num.toString();
    while (num.length < size) num = "0" + num;
    return num;
}




for (let i = 0; i < 365; i++){
var xdate=new Date(now.getTime()+(i*60*60*24*1000));
console.log(xdate);
var datestr=xdate.getFullYear()+"-"+pad(xdate.getMonth()+1,2)+'-'+pad(xdate.getDate(),2)

if(i==0){
results.push({"label": datestr, "value":1, weight: 1.3})
}else{


var events=0

 for (let item of devents) {
    if(item.date==datestr){
	console.log(item); 
   events=item.count;
    }
 }

value=null

if(events){
value=events
results.push({"label": datestr, "value": 0, "weight":1.2})
}else{
results.push({"label": datestr})
}
}


}


function value2color(value){

if (isNaN(value)) {
return "#aaa";
}

if (value) {
return "#0f0";
}else{
return "#f00";
}

}

function drawText(text, x, y, size, font)
{
    ctx.font = `${size}px ${font}`
    ctx.fillText(text, x, y)
}

function draw(){
paths=[];

var canvas=document.querySelector("canvas");
    canvas.width = 800
    canvas.height = 800
    ctx.translate( window.innerWidth / 2, window.innerHeight / 2 )
    ctx.scale(cameraZoom, cameraZoom)
    ctx.translate( -window.innerWidth / 2 + cameraOffset.x, -window.innerHeight / 2 + cameraOffset.y )
    ctx.clearRect(0,0, window.innerWidth, window.innerHeight)
    ctx.fillStyle = "#000";

    let sum = 0;
    let currentAngle = 0;


currentAngle=-Math.PI/2

    for (let item of results) {

        portionAngle = (1 / results.length) * 2 * Math.PI;

center=[400,400];
oradius=300;
iradius=200;
intervalspacingi=0.01;
intervalspacingo=0.005;


var weight=1;
if(item.weight){
weight=item.weight;
}
oradius=(oradius-iradius)*weight+iradius;


//interval area
var path = new Path2D();
//ctx = document.querySelector("canvas").getContext("2d");
ctx.beginPath();
path.moveTo(center[0], center[1]); 
P1=[iradius*Math.cos(currentAngle+intervalspacingi)+center[0],iradius*Math.sin(currentAngle+intervalspacingi)+center[1]]
P2=[oradius*Math.cos(currentAngle+intervalspacingo)+center[0],oradius*Math.sin(currentAngle+intervalspacingo)+center[1]]
P3=[oradius*Math.cos(currentAngle+portionAngle)+center[0],oradius*Math.sin(currentAngle+portionAngle)+center[1]],
P4=[iradius*Math.cos(currentAngle+portionAngle)+center[0],iradius*Math.sin(currentAngle+portionAngle)+center[1]]
path.moveTo(P1[0],P1[1]);
path.lineTo(P2[0],P2[1]);

path.arc(center[0],center[1],oradius,(currentAngle+intervalspacingo),(currentAngle+portionAngle));

//path.lineTo(P3[0],P3[1]);
path.lineTo(P4[0],P4[1]);
path.lineTo(P1[0], P1[1]);

//ctx.lineTo(200, 200); 
ctx.moveTo(center[0], center[1]); 
//ctx.moveTo(200, 200); 

ctx.fillStyle = value2color(item.value)
//release
ctx.fill(path);

path.label=item.label;
path.value=item.value;
path.item=item;

paths.push(path);

//debug
//ctx.stroke(path);


if(item.strokeStyle){
ctx.strokeStyle=item.strokeStyle;
}
ctx.stroke(path);
        currentAngle += portionAngle;
        }
        

requestAnimationFrame( draw )


}

draw();


console.log(paths);
//alert(path.label);

// Listen for mouse moves
var canvas=document.querySelector("canvas");
//var ctx=canvas.getContext('2d');

/*

canvas.addEventListener('click', function(event) {


for (var path in paths){
  // Check whether point is inside circle
  if (ctx.isPointInPath(paths[path], event.offsetX, event.offsetY)) {
// alert(paths[path].label+'='+paths[path].value);
  }
}
});

canvas.addEventListener('mousemove', function(event) {


for (var path in paths){
  // Check whether point is inside circle
  if (ctx.isPointInPath(paths[path], event.offsetX, event.offsetY)) {
    ctx.strokeStyle = '#ff0';
    ctx.stroke(paths[path]);
// alert(paths[path].label+'='+paths[path].value);
 
  }else {

    ctx.strokeStyle = '#000';//value2color(paths[path].value);
    ctx.stroke(paths[path]);

  }

//alert(path.label);
}
  // Draw circle
  //ctx.clearRect(0, 0, canvas.width, canvas.height);
  //ctx.fill(circle);
});

*/

// Gets the relevant location from a mouse or single touch event
function getEventLocation(e)
{
    if (e.touches && e.touches.length == 1)
    {
        return { x:e.touches[0].clientX, y: e.touches[0].clientY }
    }
    else if (e.clientX && e.clientY)
    {
        return { x: e.clientX, y: e.clientY }        
    }
}


function onPointerDown(e)
{
    isDragging = true
    dragStart.x = getEventLocation(e).x/cameraZoom - cameraOffset.x
    dragStart.y = getEventLocation(e).y/cameraZoom - cameraOffset.y
}

function onPointerUp(e)
{
    isDragging = false
    initialPinchDistance = null
    lastZoom = cameraZoom
}

function onPointerMove(e)
{
    if (isDragging)
    {
        cameraOffset.x = getEventLocation(e).x/cameraZoom - dragStart.x
        cameraOffset.y = getEventLocation(e).y/cameraZoom - dragStart.y
    }else{
    
    for (var path in paths){
  // Check whether point is inside circle
  if (ctx.isPointInPath(paths[path], event.offsetX, event.offsetY)) {
    paths[path].item.strokeStyle = '#ff0';
    
    document.querySelector("input[name=label]").value=paths[path].item.label
    document.querySelector("input[name=value]").value=paths[path].item.value

//    ctx.stroke(paths[path]);
// alert(paths[path].label+'='+paths[path].value);
 
 
 
  }else {
//    document.querySelector("input[name=label]").value=""
//    document.querySelector("input[name=value]").value=""

    paths[path].item.strokeStyle = '#000';//value2color(paths[path].value);
    ctx.stroke(paths[path]);
  }

    }}
}

function handleTouch(e, singleTouchHandler)
{
    if ( e.touches.length == 1 )
    {
        singleTouchHandler(e)
    }
    else if (e.type == "touchmove" && e.touches.length == 2)
    {
        isDragging = false
        handlePinch(e)
    }
}

//let initialPinchDistance = null
//let lastZoom = cameraZoom

function handlePinch(e)
{
    e.preventDefault()
    
    let touch1 = { x: e.touches[0].clientX, y: e.touches[0].clientY }
    let touch2 = { x: e.touches[1].clientX, y: e.touches[1].clientY }
    
    // This is distance squared, but no need for an expensive sqrt as it's only used in ratio
    let currentDistance = (touch1.x - touch2.x)**2 + (touch1.y - touch2.y)**2
    
    if (initialPinchDistance == null)
    {
        initialPinchDistance = currentDistance
    }
    else
    {
        adjustZoom( null, currentDistance/initialPinchDistance )
    }
}

function adjustZoom(zoomAmount, zoomFactor)
{
    if (!isDragging)
    {
        if (zoomAmount)
        {
            cameraZoom += zoomAmount
        }
        else if (zoomFactor)
        {
            console.log(zoomFactor)
            cameraZoom = zoomFactor*lastZoom
        }
        
        cameraZoom = Math.min( cameraZoom, MAX_ZOOM )
        cameraZoom = Math.max( cameraZoom, MIN_ZOOM )
        
        console.log(zoomAmount)
    }
}


canvas.addEventListener('mousedown', onPointerDown)
canvas.addEventListener('touchstart', (e) => handleTouch(e, onPointerDown))
canvas.addEventListener('mouseup', onPointerUp)
canvas.addEventListener('touchend',  (e) => handleTouch(e, onPointerUp))
canvas.addEventListener('mousemove', onPointerMove)
canvas.addEventListener('touchmove', (e) => handleTouch(e, onPointerMove))
canvas.addEventListener( 'wheel', (e) => adjustZoom(e.deltaY*SCROLL_SENSITIVITY))

</script>
</html>
<?php
    }
}
