<style type="text/css">
    .fancy-button {
    background: linear-gradient(to right, #25aae1, #4481eb, #04befe, #3f86ed);
    color: #fff;
    margin: 3px;
    padding: 17px 60px;
    text-align: center;
    background-size: 300% 100%;
    overflow: hidden;
    position: relative;
    box-shadow: 0 5px 15px rgb(0 0 0 / 20%);
    width: 117px;
    }
    
    .fancy-button:after {
    content: "";
    position: absolute;
    left: 0;
    top: 0;
    height: 490%;
    width: 140%;
    color: #fff;
    background: #2467d9;
    -webkit-transition: all .5s ease-in-out;
    transition: all .5s ease-in-out;
    -webkit-transform: translateX(-98%) translateY(-25%) rotate(8deg);
    transform: translateX(-99%) translateY(-13%) rotate(56deg);
    }
    .fancy-button:hover:after{
    -webkit-transform: translateX(-9%) translateY(-25%) rotate(45deg);
    transform: translateX(-9%) translateY(-25%) rotate(45deg);
    }
    .fancy-button span {
    position: relative; 
    z-index: 1;
    color: #fff;
    }
    .btn-vertical {
    background: linear-gradient(to right, #503b8f, #684cb7, #04befe, #3f86ed);
    font-size: 13px;
    color: #fff;
    margin: 3px;
    padding: 17px 60px;
    text-align: center;
    background-size: 300% 100%;
    overflow: hidden;
    position: relative;
    box-shadow: 0 5px 15px rgb(0 0 0 / 20%);
    /*width: 117px;*/
    }
    .btn-vertical:after {
    /*content: "";
    position: absolute;
    left: 0;
    top: 0;
    height: 478%;
    width: 147%;
    color: #fff;
    background: #2467d9;
    -webkit-transition: all .5s ease-in-out;
    transition: all .5s ease-in-out;
    -webkit-transform: translateX(-98%) translateY(-25%) rotate(8deg);
    transform: translateX(-99%) translateY(-13%) rotate(56deg);*/
    content: "";
    position: absolute;
    left: 0;
    top: 0;
    height: 538%;
    width: 320%;
    color: #fff;
    background: #2467d9;
    -webkit-transition: all .5s ease-in-out;
    transition: all .5s ease-in-out;
    -webkit-transform: translateX(-98%) translateY(-25%) rotate(8deg);
    transform: translateX(-111%) translateY(-13%) rotate(60deg);
    }
    /*.btn-vertical:hover:after{
    -webkit-transform: translateX(-9%) translateY(-25%) rotate(45deg);
    transform: translateX(-9%) translateY(-25%) rotate(45deg);
    }*/
    .btn-vertical span {
    position: relative; 
    z-index: 1;
    color: #fff;
    }
         
    .mb-2{
    margin-bottom: 0.5rem!important;
    }
    .nav-pills li.active a{
    background: #333 !important;
    }
    .backto-main-menu {
    /*display: inline-block;
    float: left;*/
    background: hsl(256deg 41% 49%);
    padding: 7px 11px;
    color: #fff;
    cursor: pointer;
    border-radius: 50%;
    }
    /*.approval_topsec {
    position: relative;
    }*/
    
    .backto-top-menu {
    position: absolute;
    right: 18px;
    top: 7px;
    display: inline-block;
    float: left;
    background: hsl(256deg 41% 49%);
    padding: 7px 11px;
    color: #fff;
    cursor: pointer;
    }
    .btn-outline {
    color: #040404;
    background-color: #ffffff;
    border-color: #4fbfa8;
    font-weight: bold;
    border-radius: 0;
    }
</style>