setup:
created static json file: storage/app/private/weather.json

added controller WeatherController

added index method to WeatherController which retrieves json data, converts to php object and passes it to 'weather.index' view . then returns view

added route /weather , tells it to call index method of WeatherController

added weather.index blade template.  blade takes objects and inserts them into html table
