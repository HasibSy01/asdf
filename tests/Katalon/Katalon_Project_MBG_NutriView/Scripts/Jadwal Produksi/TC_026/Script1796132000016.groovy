import static com.kms.katalon.core.checkpoint.CheckpointFactory.findCheckpoint
import static com.kms.katalon.core.testcase.TestCaseFactory.findTestCase
import static com.kms.katalon.core.testdata.TestDataFactory.findTestData
import static com.kms.katalon.core.testobject.ObjectRepository.findTestObject
import static com.kms.katalon.core.testobject.ObjectRepository.findWindowsObject
import com.kms.katalon.core.checkpoint.Checkpoint as Checkpoint
import com.kms.katalon.core.cucumber.keyword.CucumberBuiltinKeywords as CucumberKW
import com.kms.katalon.core.mobile.keyword.MobileBuiltInKeywords as Mobile
import com.kms.katalon.core.model.FailureHandling as FailureHandling
import com.kms.katalon.core.testcase.TestCase as TestCase
import com.kms.katalon.core.testdata.TestData as TestData
import com.kms.katalon.core.testng.keyword.TestNGBuiltinKeywords as TestNGKW
import com.kms.katalon.core.testobject.TestObject as TestObject
import com.kms.katalon.core.webservice.keyword.WSBuiltInKeywords as WS
import com.kms.katalon.core.webui.keyword.WebUiBuiltInKeywords as WebUI
import com.kms.katalon.core.windows.keyword.WindowsBuiltinKeywords as Windows
import internal.GlobalVariable as GlobalVariable
import org.openqa.selenium.Keys as Keys

WebUI.openBrowser('')
WebUI.maximizeWindow()
WebUI.navigateToUrl(GlobalVariable.BASE_URL + '/login')
WebUI.setText(findTestObject('Page_MBG NutriView - LOGIN/input_Masukkan username petugas'), 'admin_uji')
WebUI.setText(findTestObject('Page_MBG NutriView - LOGIN/input_'), 'Admin#Uji2026')
WebUI.click(findTestObject('Page_MBG NutriView - LOGIN/button_Masuk ke Sistem'))
WebUI.waitForPageLoad(10)
WebUI.navigateToUrl(GlobalVariable.BASE_URL + '/admin/jadwal-produksi')
String petugasBentrok = 'Petugas Bentrok ' + System.currentTimeMillis()
WebUI.click(findTestObject('Page_Jadwal_Produksi/button_Tambah_Rencana_Jadwal'))
WebUI.setText(findTestObject('Page_Jadwal_Produksi/input_Tahap_Jadwal'), 'Olah · Uji 1')
WebUI.setText(findTestObject('Page_Jadwal_Produksi/input_Petugas_Jadwal'), petugasBentrok)
WebUI.setText(findTestObject('Page_Jadwal_Produksi/input_Mulai_Jadwal'), '06:00')
WebUI.setText(findTestObject('Page_Jadwal_Produksi/input_Selesai_Jadwal'), '07:00')
WebUI.click(findTestObject('Page_Jadwal_Produksi/button_Simpan_Jadwal'))
WebUI.waitForPageLoad(10)
WebUI.click(findTestObject('Page_Jadwal_Produksi/button_Tambah_Rencana_Jadwal'))
WebUI.setText(findTestObject('Page_Jadwal_Produksi/input_Tahap_Jadwal'), 'Olah · Uji 2')
WebUI.setText(findTestObject('Page_Jadwal_Produksi/input_Petugas_Jadwal'), petugasBentrok)
WebUI.setText(findTestObject('Page_Jadwal_Produksi/input_Mulai_Jadwal'), '06:30')
WebUI.setText(findTestObject('Page_Jadwal_Produksi/input_Selesai_Jadwal'), '07:30')
WebUI.click(findTestObject('Page_Jadwal_Produksi/button_Simpan_Jadwal'))
WebUI.waitForPageLoad(10)
WebUI.verifyTextPresent('Jadwal bentrok', false)
WebUI.closeBrowser()
