const axios = require("axios");
const { apikey } = require("./config");

async function checkNumberOnWhatsapp() {
    try {
        const response = await axios.post(
            "https://api.api.apiwap.com/api/v1/whatsapp/check-number",
            { phoneNumber: "+254795491469" },
            {
                headers: { Authorization: `Bearer ${apikey}` }
            }
        );
        console.log(response.data);
    } catch (error) {
        console.log(error.response?.data || error.message);
    }
}

checkNumberOnWhatsapp();

