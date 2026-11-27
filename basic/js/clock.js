// Code For Running Clock At Header


var timerID = null;
var timerRunning = false;

function stopclock ()
{
        if(timerRunning)
        clearTimeout(timerID);
        timerRunning = false;
}
                                                                       
function showtime ()
{
        var now = new Date();
        var hours = now.getHours();
		
		//STARTS {Code added by Jitendra}
		 if(hours == 12)
		{
		  var slot="PM";
		}
		 
		 else if(hours > 12)
		{
			var x=hours;
			var hours=x-12;
			var timeValue=hours;
			var slot="PM";
		}
		else
		{
			var timeValue=hours;
			var slot="AM";
		}
		//END
		
        var minutes = now.getMinutes();
        var seconds = now.getSeconds();
        var timeValue = hours;
		timeValue += ((minutes < 10) ? ":0" : ":") + minutes;
        timeValue += ((seconds < 10) ? ":0" : ":") + seconds;
		document.getElementById('time').innerHTML = timeValue+" "+slot;
		
				
		timerID = setTimeout("showtime()",1000);
        timerRunning = true;
}
function startclock () 
{
        stopclock();
        showtime();
}
